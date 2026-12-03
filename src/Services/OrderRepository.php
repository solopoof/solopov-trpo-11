<?php
declare(strict_types=1);
namespace App\Services;
use App\Models\OrderData;
final class OrderRepository {
 public function __construct(private string $file) {}
 public function all(): array { if(!is_file($this->file))return []; $raw=file_get_contents($this->file); if($raw===false)throw new \RuntimeException('Не удалось прочитать заказы'); $rows=json_decode($raw,true); if(!is_array($rows))throw new \RuntimeException('Файл заказов повреждён'); return $rows; }
 public function save(OrderData $order): string { $rows=$this->all(); $id='ORD-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))); $rows[]=['id'=>$id,'created_at'=>date(DATE_ATOM),'name'=>$order->name,'email'=>$order->email,'delivery'=>$order->delivery,'address'=>$order->address,'items'=>$order->items,'total'=>$order->total]; $dir=dirname($this->file); if(!is_dir($dir)&&!mkdir($dir,0775,true)&&!is_dir($dir))throw new \RuntimeException('Не удалось создать каталог заказов'); $json=json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); $tmp=$this->file.'.tmp'; if(file_put_contents($tmp,$json,LOCK_EX)===false || !rename($tmp,$this->file)){@unlink($tmp);throw new \RuntimeException('Не удалось сохранить заказ');} return $id; }
 public function find(string $id): ?array { foreach($this->all() as $row)if(($row['id']??'')===$id)return $row; return null; }
}
