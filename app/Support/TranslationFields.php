<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use App\Models\{Governorate,Place,PlaceCategory,EventCategory,Event,Food,Tradition,Company,Hotel,Restaurant,TourGuide,TourismProgram,ProgramActivity,Review};

class TranslationFields
{
    const LOCALES=['en','ar','fr'];
    const MODELS=[
        'governorate'=>[Governorate::class,['name','description','carousel_region','carousel_summary','carousel_landmark','carousel_landmark_description']],
        'place'=>[Place::class,['name','description','address']],
        'place_category'=>[PlaceCategory::class,['name','description']],
        'event_category'=>[EventCategory::class,['name','description']],
        'event'=>[Event::class,['name','description','location']],
        'food'=>[Food::class,['name','description']],
        'tradition'=>[Tradition::class,['name','description','occasion']],
        'company'=>[Company::class,['name','description']],
        'hotel'=>[Hotel::class,['name','description','address']],
        'restaurant'=>[Restaurant::class,['name','description','address','cuisine_type']],
        'guide'=>[TourGuide::class,['bio','qualification']],
        'program'=>[TourismProgram::class,['name','description']],
        'activity'=>[ProgramActivity::class,['name','description']],
        'review'=>[Review::class,['comment','owner_reply']],
    ];
    public static function fields(Model $m): array {
        foreach(self::MODELS as [$class,$fields])if($m instanceof $class)return array_values(array_filter($fields,fn($f)=>$m instanceof Review || $m->hasCast($f,'array')));
        return [];
    }
    public static function hash(string $text): string {return hash('sha256',"vj-translation-v1\0".$text);}
    public static function clean($v): array {
        return array_filter(array_intersect_key(is_array($v)?$v:[],array_flip(self::LOCALES)),fn($s)=>is_string($s)&&trim($s)!=='');
    }
    public static function metadata(Model $m): array {return json_decode($m->getAttribute('translation_meta')??'{}',true)?:[];}
    public static function setMetadata(Model $m,array $meta): void {
        $m->setAttribute('translation_meta',json_encode($meta,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
        $m->setAttribute('translation_pending',collect($meta)->contains(fn($x)=>!empty($x['pending'])));
    }
    public static function capture(Model $m,bool $backfill=false): void {
        $meta=self::metadata($m);
        foreach(self::fields($m) as $f){
            if(!$backfill&&!$m->isDirty($f)&&isset($meta[$f]))continue;
            if($backfill&&isset($meta[$f]))continue;
            $value=$m->getAttribute($f);
            $scalar=$m instanceof Review;
            $new=$scalar?(is_string($value)&&trim($value)!==''?['en'=>$value]:[]):self::clean($value);
            if(!$new){unset($meta[$f]);continue;}
            $old=$scalar?['en'=>$m->getOriginal($f)]:self::clean($m->getOriginal($f));
            $changed=array_filter($new,fn($v,$k)=>!$m->exists||($old[$k]??null)!==$v,ARRAY_FILTER_USE_BOTH);
            if(!$backfill&&!$changed&&isset($meta[$f]))continue;
            $prev=$meta[$f]??[];
            // The existing owner forms use the en slot as source input, regardless of actual language.
            $source=$changed['en']??($changed?reset($changed):($new['en']??reset($new)));
            $sourceSlot=isset($changed['en'])?'en':($changed?array_key_first($changed):(isset($new['en'])?'en':array_key_first($new)));
            $manual=$prev['manual']??[];
            if(!$scalar){
                foreach($new as $loc=>$text){
                    if($loc!==$sourceSlot && (!$m->exists||$backfill||!isset($meta[$f])||isset($changed[$loc])))$manual[$loc]=$text;
                }
                // Existing explicitly translated records are preserved as manual entries.
                if(!isset($meta[$f])&&count($new)===3&&($backfill||!$m->exists)){$manual=$new;}
            }
            if(!$scalar && isset($prev['manual'][$sourceSlot]) && isset($changed[$sourceSlot]))unset($manual[$sourceSlot]);
            if(!$scalar&&!isset($meta[$f])&&count($new)===3&&(!$changed||$backfill))$manual=$new;
            $hash=self::hash($source);
            $translations=$manual;
            if($hash===($prev['hash']??null))$translations=array_replace($prev['translations']??[],$manual);
            elseif(!$scalar)$translations[$sourceSlot]=$source;
            $pending=count($manual)<3 && ($hash!==($prev['hash']??null)||!empty($prev['pending']));
            $meta[$f]=['source'=>$source,'hash'=>$hash,'source_slot'=>$sourceSlot,'manual'=>$manual,'translations'=>$translations,'pending'=>$pending,'attempts'=>0,'retry_at'=>null];
            if(!$scalar)$m->setAttribute($f,$translations);
        }
        self::setMetadata($m,$meta);
    }
    public static function localized(Model $m,string $field): string {
        $entry=self::metadata($m)[$field]??null;
        if(!$entry)return is_array($m->$field)?PublicContent::text($m->$field):(string)($m->$field??'');
        return $entry['translations'][app()->getLocale()]??$entry['source']??'';
    }
}
