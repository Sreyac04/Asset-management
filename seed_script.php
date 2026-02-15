<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$brand = \App\Models\Asset\AssetBrand::where('name', 'LIKE', '%Dell%')->first();
$category = \App\Models\Asset\AssetCategory::where('name', 'LIKE', '%Laptop%')->first();

if ($brand && $category) {
    if(!$brand->categories->contains($category->id)) {
        $brand->categories()->attach($category->id);
        echo "Linked " . $brand->name . " to " . $category->name . "\n";
    } else {
        echo "Already linked " . $brand->name . " to " . $category->name . "\n";
    }
} else {
    echo "Dell or Laptop not found.\n";
}
