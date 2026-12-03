<?php
declare(strict_types=1);
namespace App\Controllers;
final class CatalogController extends BaseController {
 public function index(): void { $repo=$this->products(); $items=$repo->all(); $category=filter_input(INPUT_GET,'category',FILTER_VALIDATE_INT); $sort=(string)($_GET['sort']??'name'); if($category!==null&&$category!==false)$items=array_values(array_filter($items,fn($p)=>$p->categoryId===$category)); if($sort==='price')usort($items,fn($a,$b)=>$a->price<=>$b->price); else usort($items,fn($a,$b)=>strcmp($a->name,$b->name)); $this->render('catalog',['title'=>'Каталог','items'=>$items,'categories'=>$repo->categories(),'category'=>$category,'sort'=>$sort]); }
 public function show(): void { $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $product=$id?$this->products()->find($id):null; if(!$product){http_response_code(404);$this->render('404',['title'=>'Товар не найден']);return;} $this->render('product',['title'=>$product->name,'product'=>$product]); }
}
