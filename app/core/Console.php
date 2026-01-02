<?php
namespace App\Core;

class Console
{
    public static function clearScreen(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            system('cls');
        } else {
            system('clear');
        }
    }

    public static function printLine(string $message, string $color = 'default'): void
    {
        $colors = [
            'black' => '0;30',
            'red' => '0;31',
            'green' => '0;32',
            'yellow' => '1;33',
            'blue' => '0;34',
            'magenta' => '0;35',
            'cyan' => '0;36',
            'white' => '1;37',
            'default' => '0',
        ];

        $colorCode = $colors[$color] ?? $colors['default'];
        echo "\033[{$colorCode}m{$message}\033[0m" . PHP_EOL;
    }

    public static function readInput(string $prompt): string
    {
        echo $prompt . " ";
        return trim(fgets(STDIN));
    }

    public static function displayMenu(string $title, array $options): void
    {
        self::clearScreen();
        self::printLine("=== " . strtoupper($title) . " ===", 'cyan');
        self::printLine(str_repeat("=", 50), 'cyan');
        
        foreach ($options as $key => $option) {
            self::printLine("{$key}. {$option}", 'yellow');
        }
        
        self::printLine(str_repeat("=", 50), 'cyan');
    }
}