<?php
declare(strict_types=1);
namespace App\Services;
final class OrderValidator {
 public function __construct(private array $deliveryMethods) {}
 public function validate(array $input): array {
  $data=['name'=>trim((string)($input['name']??'')),'email'=>trim((string)($input['email']??'')),'delivery'=>trim((string)($input['delivery']??'')),'address'=>trim((string)($input['address']??''))]; $errors=[];
  if($data['name']==='')$errors['name']='Укажите имя.';
  if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL))$errors['email']='Укажите корректный email.';
  if(!isset($this->deliveryMethods[$data['delivery']]))$errors['delivery']='Выберите доступный способ доставки.';
  if($data['delivery']==='courier' && $data['address']==='')$errors['address']='Укажите адрес доставки.';
  return [$data,$errors];
 }
}
