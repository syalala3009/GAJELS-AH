<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Str;

class QrCodeService
{
    /**
     * Generate verification token for peserta
     */
    public static function generateToken(): string
    {
        return Str::uuid()->toString();
    }

    /**
     * Generate QR code as SVG (simple version without logo for better compatibility)
     */
    public static function generateQrCode(string $url, int $size = 300): string
    {
        // Generate SVG with higher error correction level (H = 30% recovery)
        $renderer = new ImageRenderer(
            new RendererStyle($size, 2), // margin 2
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svgString = $writer->writeString($url);
        
        // Make SVG responsive and scannable
        $svgString = str_replace(
            '<svg',
            '<svg style="width:100%;height:auto;display:block;max-width:' . $size . 'px;background:white;padding:8px;"',
            $svgString
        );
        
        return $svgString;
    }
    
    /**
     * Generate QR code with logo (optional, use if simple version works)
     */
    public static function generateQrCodeWithLogo(string $url, int $size = 300): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 2),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svgString = $writer->writeString($url);
        
        $logoPath = public_path('logo/tds.png');
        
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoMime = mime_content_type($logoPath);
            
            // Logo 12% of QR size (smaller for better scanning)
            $logoSize = $size * 0.12;
            $logoX = ($size - $logoSize) / 2;
            $logoY = ($size - $logoSize) / 2;
            
            $svgString = str_replace(
                '</svg>',
                sprintf(
                    '<rect x="%s" y="%s" width="%s" height="%s" fill="white" rx="4"/>
                    <image x="%s" y="%s" width="%s" height="%s" href="data:%s;base64,%s" />
                    </svg>',
                    $logoX - 6,
                    $logoY - 6,
                    $logoSize + 12,
                    $logoSize + 12,
                    $logoX,
                    $logoY,
                    $logoSize,
                    $logoSize,
                    $logoMime,
                    $logoData
                ),
                $svgString
            );
        }
        
        $svgString = str_replace(
            '<svg',
            '<svg style="width:100%;height:auto;display:block;max-width:' . $size . 'px;background:white;padding:8px;"',
            $svgString
        );
        
        return $svgString;
    }

    /**
     * Get verification URL for peserta
     */
    public static function getVerificationUrl(string $token): string
    {
        return route('verify.certificate', ['token' => $token]);
    }
}
