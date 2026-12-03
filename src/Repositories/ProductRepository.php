<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Models\Product; use App\Models\Category;
final class ProductRepository {
 public function __construct(private string $productsFile, private string $categoriesFile) {}
 private function rows(string $file): array { $raw=@file_get_contents($file); if($raw===false) throw new \RuntimeException('Не удалось прочитать dataset: '.$file); $data=json_decode($raw,true,512,JSON_THROW_ON_ERROR); if(!is_array($data)) throw new \RuntimeException('Некорректный dataset'); return $data; }
 public function all(): array { return array_map(fn($r)=>new Product((int)$r['id'],(string)$r['name'],(int)$r['price'],(int)($r['category_id']??0),(int)($r['stock']??999)), $this->rows($this->productsFile)); }
 public function categories(): array { return array_map(fn($r)=>new Category((int)$r['id'],(string)$r['name']),$this->rows($this->categoriesFile)); }
 public function find(int $id): ?Product { foreach($this->all() as $p) if($p->id===$id)return $p; return null; }
}
