param(
    [Parameter(Mandatory = $true)][string]$Domain
)

$Domain = $Domain.TrimEnd('/')
$response = Invoke-WebRequest -Uri "$Domain/" -UseBasicParsing -TimeoutSec 30

$csp = @($response.Headers['Content-Security-Policy'])
Write-Output "CSP header count: $($csp.Count)"
foreach ($value in $csp) { Write-Output "CSP: $value" }

$required = @("default-src 'self'", "object-src 'none'", "frame-ancestors 'self'", 'upgrade-insecure-requests')
foreach ($directive in $required) {
    $present = ($csp -join ' ').Contains($directive)
    Write-Output "$directive => $present"
}

$html = $response.Content
Write-Output "Meta CSP duplicated: $($html.Contains('http-equiv=' + [char]34 + 'Content-Security-Policy' + [char]34))"
Write-Output "Plain mailto present in HTML: $($html.Contains('mailto:twinasafaris@gmail.com') -or $html.Contains('mailto:info@twinasafaris.com'))"
Write-Output "Obfuscated cfemail present: $($html.Contains('data-cfemail'))"

$gallery = Invoke-WebRequest -Uri "$Domain/gallery" -UseBasicParsing -TimeoutSec 30
Write-Output "Gallery HTTP: $([int]$gallery.StatusCode)"
$booking = Invoke-WebRequest -Uri "$Domain/tours/christmas-new-year-tanzania-safari-2026-2027/book" -UseBasicParsing -TimeoutSec 30
Write-Output "Booking HTTP: $([int]$booking.StatusCode)"
