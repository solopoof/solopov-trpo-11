<?php
declare(strict_types=1);
namespace App\Controllers;
abstract class BaseController {
 protected function render(string $view,array $data=[]): void { extract($data,EXTR_SKIP); require dirname(__DIR__,2).'/views/layout.php'; }
 protected function products(): \App\Repositories\ProductRepository { return new \App\Repositories\ProductRepository(dirname(__DIR__,2).'/dataset/products.json',dirname(__DIR__,2).'/dataset/categories.json'); }
 protected function cart(): \App\Services\CartService { $file=dirname(__DIR__,2).'/dataset/cart_products.json'; $repo=is_file($file)?new \App\Repositories\ProductRepository($file,dirname(__DIR__,2).'/dataset/categories.json'):$this->products(); return new \App\Services\CartService($repo); }
 protected function deliveries(): array { $file=dirname(__DIR__,2).'/dataset/delivery_methods.json'; if(!is_file($file))return ['pickup'=>['id'=>'pickup','title'=>'Самовывоз','price'=>0],'courier'=>['id'=>'courier','title'=>'Курьер','price'=>450]]; $rows=json_decode((string)file_get_contents($file),true)??[]; $out=[]; foreach($rows as $r)$out[$r['id']]=$r; return $out; }
}
