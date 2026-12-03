<?php
declare(strict_types=1);
namespace App\Controllers;
final class HomeController extends BaseController { public function index(): void { $file=dirname(__DIR__,2).'/dataset/pages.json'; $page=is_file($file)?(json_decode((string)file_get_contents($file),true)??[]):['store_name'=>'Учебный магазин','tagline'=>'Каталог учебных товаров','benefits'=>[]]; $this->render('home',['title'=>$page['store_name']??'Магазин','page'=>$page]); } public function about(): void {$this->render('about',['title'=>'О магазине']);} }
