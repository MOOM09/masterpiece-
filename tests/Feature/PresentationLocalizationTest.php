$p = "tests/Feature/PresentationLocalizationTest.php"
$path = (Resolve-Path $p).Path
$s = [System.IO.File]::ReadAllText($path)

$s = $s.Replace(
    '->assertSee(''class="partner-sidebar"'', false)',
    '->assertSee(''class="siteHeader"'', false)'
)

$s = $s.Replace(
    '->assertDontSee(''class="siteHeader"'', false)',
    '->assertDontSee(''class="partner-sidebar"'', false)'
)

$s = $s.Replace(
    '$this->get(''/owner/ai-chat'')->assertOk()' + "`n",
    '$this->get(''/owner/ai-chat'')->assertOk()' + "`n"
)

$s = [regex]::Replace(
    $s,
    '(\$this->get\(''/owner/ai-chat''\)->assertOk\(\)\s*)->assertSee\(''class="siteHeader"'', false\)',
    '$1->assertSee(''class="partner-sidebar"'', false)' + "`n            " + '->assertDontSee(''class="siteHeader"'', false)'
)

[System.IO.File]::WriteAllText(
    $path, $s, [System.Text.UTF8Encoding]::new($false)
)

php artisan config:clear
php artisan test --filter=PresentationLocalizationTest
git diff --check