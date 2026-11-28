<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Memory_model::class, function (Faker\Generator $faker) {
    try {
        list($modelcode, $machine_name, $machine_model, $machine_desc, $cpu, $cores, $memory) =
            FakerDataStore::get('memory_factory', 'machine');
    } catch (\Throwable $th) {
        $memory = 16;
        $cpu = 'Apple M2';
    }

    // Real rows: name "Apple M2 Memory", free/active/wired as byte counts (not "X GB")
    $totalBytes = $memory * 1024 * 1024 * 1024;
    $pressure = $faker->numberBetween(20, 60);
    $free = (int) ($totalBytes * $faker->numberBetween(1, 5) / 100);
    $active = (int) ($totalBytes * $faker->numberBetween(20, 45) / 100);
    $wired = (int) ($totalBytes * $faker->numberBetween(8, 20) / 100);
    $chip = preg_replace('/\s+(Pro|Max|Ultra)$/', '', $cpu);
    $swapTotal = $faker->randomElement([0, 0, 1024000000, 6144000000]);
    $swapUsed = $swapTotal ? (int) ($swapTotal * $faker->numberBetween(0, 80) / 100) : 0;

    return [
        'name' => $chip . ' Memory',
        'dimm_size' => $memory . ' GB',
        'dimm_speed' => '',
        'dimm_type' => strpos($cpu, 'M1') !== false ? 'LPDDR4' : 'LPDDR5',
        'dimm_status' => '',
        'dimm_manufacturer' => $faker->randomElement(['Micron', 'Micron', 'Hynix']),
        'dimm_part_number' => '',
        'dimm_serial_number' => '',
        'dimm_ecc_errors' => '',
        'global_ecc_state' => '',
        'is_memory_upgradeable' => 0,
        'free' => (string) $free,
        'active' => (string) $active,
        'inactive' => (string) (int) ($totalBytes * 0.05),
        'speculative' => (string) $faker->numberBetween(1000000, 50000000),
        'throttled' => '0',
        'wireddown' => (string) $wired,
        'purgeable' => (string) $faker->numberBetween(10000000, 200000000),
        'translationfaults' => (string) $faker->numberBetween(100000, 900000),
        'copyonwrite' => (string) $faker->numberBetween(10000, 90000),
        'zerofilled' => (string) $faker->numberBetween(50000, 400000),
        'reactivated' => (string) $faker->numberBetween(1000, 20000),
        'purged' => (string) $faker->numberBetween(1000, 50000),
        'filebacked' => (string) $faker->numberBetween(100000, 800000),
        'anonymous' => (string) $faker->numberBetween(100000, 800000),
        'storedincompressor' => (string) $faker->numberBetween(0, 500000000),
        'occupiedbycompressor' => (string) $faker->numberBetween(0, 200000000),
        'decompressions' => (string) $faker->numberBetween(1000, 50000),
        'compressions' => (string) $faker->numberBetween(1000, 80000),
        'pageins' => (string) $faker->numberBetween(10000, 500000),
        'pageouts' => (string) $faker->numberBetween(0, 5000),
        'swapins' => (string) $faker->numberBetween(0, 2000),
        'swapouts' => (string) $faker->numberBetween(0, 2000),
        'memorypressure' => $pressure,
        'swaptotal' => (string) $swapTotal,
        'swapused' => (string) $swapUsed,
        'swapfree' => (string) max(0, $swapTotal - $swapUsed),
        'swapencrypted' => '1',
    ];
});
