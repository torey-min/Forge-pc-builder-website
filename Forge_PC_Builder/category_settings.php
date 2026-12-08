<?php
// Settings for each category: which specs table to use,
// which columns get a dropdown, and which columns get a slider.
// $category must be set before this file is included.
// The column names here are typed by us, never by the user, so they are safe to put in SQL.

$spec_table = '';
$dropdowns = [];
$sliders = [];

if ($category == 'CPU') {
    $spec_table = 'cpu_specs';
    $dropdowns = ['socket' => 'Socket'];
    $sliders = [
        'cores' => 'Cores',
        'threads' => 'Threads',
        'base_clock_ghz' => 'Base clock (GHz)',
        'boost_clock_ghz' => 'Boost clock (GHz)',
        'tdp_w' => 'TDP (W)',
    ];
} elseif ($category == 'GPU') {
    $spec_table = 'gpu_specs';
    $dropdowns = ['power_connectors' => 'Power connector'];
    $sliders = [
        'vram_gb' => 'VRAM (GB)',
        'length_mm' => 'Length (mm)',
        'tdp_w' => 'TDP (W)',
    ];
} elseif ($category == 'Motherboard') {
    $spec_table = 'motherboard_specs';
    $dropdowns = [
        'socket' => 'Socket',
        'chipset' => 'Chipset',
        'form_factor' => 'Form factor',
        'ram_type' => 'Memory type',
    ];
    $sliders = [
        'ram_slots' => 'RAM slots',
        'max_ram_gb' => 'Maximum RAM (GB)',
        'm2_slots' => 'M.2 slots',
        'sata_ports' => 'SATA ports',
    ];
} elseif ($category == 'RAM') {
    $spec_table = 'ram_specs';
    $dropdowns = ['ram_type' => 'Memory type'];
    $sliders = [
        'capacity_gb' => 'Capacity (GB)',
        'modules' => 'Modules',
        'speed_mhz' => 'Speed (MHz)',
    ];
} elseif ($category == 'Storage') {
    $spec_table = 'storage_specs';
    $dropdowns = [
        'storage_type' => 'Drive type',
        'interface' => 'Interface',
    ];
    $sliders = ['capacity_gb' => 'Capacity (GB)'];
} elseif ($category == 'PSU') {
    $spec_table = 'psu_specs';
    $dropdowns = [
        'efficiency_rating' => 'Efficiency',
        'modular' => 'Modularity',
    ];
    $sliders = ['wattage' => 'Wattage (W)'];
}
// Case has no specs table, so it only has the brand and price filters
?>
