<?php
$modelsPath = __DIR__ . '/app/Models/';

$models = [
    'Country' => "    protected \$guarded = [];\n    public function states() { return \$this->hasMany(State::class); }",
    'State' => "    protected \$guarded = [];\n    public function country() { return \$this->belongsTo(Country::class); }\n    public function cities() { return \$this->hasMany(City::class); }",
    'City' => "    protected \$guarded = [];\n    public function state() { return \$this->belongsTo(State::class); }\n    public function areas() { return \$this->hasMany(Area::class); }",
    'Area' => "    protected \$guarded = [];\n    public function city() { return \$this->belongsTo(City::class); }",
    'Category' => "    protected \$guarded = [];\n    public function subcategories() { return \$this->hasMany(Subcategory::class); }\n    public function products() { return \$this->hasMany(Product::class); }",
    'Subcategory' => "    protected \$guarded = [];\n    public function category() { return \$this->belongsTo(Category::class); }\n    public function products() { return \$this->hasMany(Product::class); }",
    'Product' => "    protected \$guarded = [];\n    public function user() { return \$this->belongsTo(User::class); }\n    public function category() { return \$this->belongsTo(Category::class); }\n    public function subcategory() { return \$this->belongsTo(Subcategory::class); }\n    public function city() { return \$this->belongsTo(City::class); }\n    public function area() { return \$this->belongsTo(Area::class); }\n    public function images() { return \$this->hasMany(ProductImage::class); }",
    'ProductImage' => "    protected \$guarded = [];\n    public function product() { return \$this->belongsTo(Product::class); }"
];

foreach ($models as $name => $code) {
    $file = $modelsPath . $name . '.php';
    if(file_exists($file)) {
        $content = file_get_contents($file);
        $content = str_replace("use HasFactory;", "use HasFactory;\n\n$code\n", $content);
        file_put_contents($file, $content);
        echo "Updated $name\n";
    }
}
