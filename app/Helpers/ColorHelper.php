<?php

namespace App\Helpers;

class ColorHelper
{
    /**
     * Darken a hex color by a percentage
     *
     * @param string $color Hex color (e.g., #007bff)
     * @param int $percent Percentage to darken (0-100)
     * @return string Darkened hex color
     */
    public static function darken($color, $percent)
    {
        // Remove # if present
        $color = ltrim($color, '#');
        
        // Convert to RGB
        $rgb = array_map('hexdec', str_split($color, 2));
        
        // Calculate darker values
        foreach ($rgb as &$value) {
            $value = max(0, $value - ($value * $percent / 100));
            $value = round($value);
        }
        
        // Convert back to hex
        return '#' . sprintf('%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }
    
    /**
     * Lighten a hex color by a percentage
     *
     * @param string $color Hex color (e.g., #007bff)
     * @param int $percent Percentage to lighten (0-100)
     * @return string Lightened hex color
     */
    public static function lighten($color, $percent)
    {
        // Remove # if present
        $color = ltrim($color, '#');
        
        // Convert to RGB
        $rgb = array_map('hexdec', str_split($color, 2));
        
        // Calculate lighter values
        foreach ($rgb as &$value) {
            $value = min(255, $value + ((255 - $value) * $percent / 100));
            $value = round($value);
        }
        
        // Convert back to hex
        return '#' . sprintf('%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }
    
    /**
     * Check if a color is light or dark
     *
     * @param string $color Hex color (e.g., #007bff)
     * @return bool True if light, false if dark
     */
    public static function isLight($color)
    {
        // Remove # if present
        $color = ltrim($color, '#');
        
        // Convert to RGB
        $rgb = array_map('hexdec', str_split($color, 2));
        
        // Calculate luminance
        $luminance = (0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2]) / 255;
        
        return $luminance > 0.5;
    }
    
    /**
     * Get contrasting text color (black or white) for a background color
     *
     * @param string $backgroundColor Hex color (e.g., #007bff)
     * @return string '#000000' or '#ffffff'
     */
    public static function getContrastingTextColor($backgroundColor)
    {
        return self::isLight($backgroundColor) ? '#000000' : '#ffffff';
    }
    
    /**
     * Convert hex color to RGB array
     *
     * @param string $color Hex color (e.g., #007bff)
     * @return array RGB values [r, g, b]
     */
    public static function hexToRgb($color)
    {
        $color = ltrim($color, '#');
        return array_map('hexdec', str_split($color, 2));
    }
    
    /**
     * Convert RGB array to hex color
     *
     * @param array $rgb RGB values [r, g, b]
     * @return string Hex color
     */
    public static function rgbToHex($rgb)
    {
        return '#' . sprintf('%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }
}
