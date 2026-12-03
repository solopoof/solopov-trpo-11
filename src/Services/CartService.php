<?php
declare(strict_types=1);
namespace App\Services;
use App\Repositories\ProductRepository;
final class CartService {
 public function __construct(private ProductRepository $products) { if(!isset($_SESSION['cart'])||!is_array($_SESSION['cart'])) $_SESSION['cart']=[]; }
 public function add(int $id): bool { $p=$this->products->find($id); if(!$p || $p->stock<1)return false; $qty=(int)($_SESSION['cart'][$id]??0); if($qty >= $p->stock)return false; $_SESSION['cart'][$id]=$qty+1; return true; }
 public function set(int $id,int $qty): bool { $p=$this->products->find($id); if(!$p||$qty<1||$qty>$p->stock)return false; $_SESSION['cart'][$id]=$qty; return true; }
 public function remove(int $id): void { unset($_SESSION['cart'][$id]); }
 public function clear(): void { $_SESSION['cart']=[]; }
 public function lines(): array { $out=[]; foreach($_SESSION['cart'] as $id=>$qty){$p=$this->products->find((int)$id); if($p && (int)$qty>0)$out[]=['product'=>$p,'quantity'=>(int)$qty,'subtotal'=>$p->price*(int)$qty];} return $out; }
 public function total(): int { return array_sum(array_column($this->lines(),'subtotal')); }
 public function count(): int { return array_sum(array_map('intval',$_SESSION['cart'])); }
}
