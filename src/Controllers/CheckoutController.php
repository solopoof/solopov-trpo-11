<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\OrderData; use App\Services\OrderValidator; use App\Services\OrderRepository;
final class CheckoutController extends BaseController {
 private function orders(): OrderRepository {return new OrderRepository(dirname(__DIR__,2).'/data/orders.json');}
 public function form(): void {$cart=$this->cart(); if(!$cart->lines()){redirect('/cart');} $this->render('checkout',['title'=>'Оформление заказа','errors'=>[],'old'=>[],'deliveries'=>$this->deliveries()]);}
 public function create(): void {if(!verify_csrf()){http_response_code(400);echo 'Ошибка CSRF';return;} $cart=$this->cart();$validator=new OrderValidator($this->deliveries());[$data,$errors]=$validator->validate($_POST); if(!$cart->lines())$errors['cart']='Корзина пуста.'; if($errors){$this->render('checkout',['title'=>'Оформление заказа','errors'=>$errors,'old'=>$data,'deliveries'=>$this->deliveries()]);return;} $delivery=$this->deliveries()[$data['delivery']];$total=$cart->total()+(int)$delivery['price'];$order=new OrderData($data['name'],$data['email'],$data['delivery'],$data['address'],$cart->lines(),$total);$id=$this->orders()->save($order);$cart->clear();$_SESSION['last_order_id']=$id;redirect('/order/success'); }
 public function success(): void {$id=(string)($_SESSION['last_order_id']??'');$order=$id!==''?$this->orders()->find($id):null;if(!$order){http_response_code(404);$this->render('404',['title'=>'Заказ не найден']);return;}$this->render('success',['title'=>'Заказ оформлен','order'=>$order,'deliveries'=>$this->deliveries()]);}
}
