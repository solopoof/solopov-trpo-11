<?php
declare(strict_types=1);
namespace App\Controllers;
final class CartController extends BaseController {
 public function index(): void {$cart=$this->cart();$this->render('cart',['title'=>'Корзина','lines'=>$cart->lines(),'total'=>$cart->total()]);}
 public function add(): void {if(!verify_csrf()){http_response_code(400);echo 'Ошибка CSRF';return;} $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT); if(!$id||!$this->cart()->add($id)){$_SESSION['flash']='Не удалось добавить товар: проверьте наличие и идентификатор.';} redirect('/cart');}
 public function update(): void {if(!verify_csrf()){http_response_code(400);echo 'Ошибка CSRF';return;} $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);$qty=filter_input(INPUT_POST,'quantity',FILTER_VALIDATE_INT); if(!$id||!$qty||!$this->cart()->set($id,$qty))$_SESSION['flash']='Некорректное количество или товар.'; redirect('/cart');}
 public function remove(): void {if(!verify_csrf()){http_response_code(400);echo 'Ошибка CSRF';return;} $id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);if($id)$this->cart()->remove($id);redirect('/cart');}
}
