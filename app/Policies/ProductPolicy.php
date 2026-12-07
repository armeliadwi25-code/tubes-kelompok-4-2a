<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    // Hanya nelayan pemilik produk yang boleh mengubah.
    public function update(User $user, Product $product): bool
    {
        return $user->fisher !== null
            && $product->fisher_id === $user->fisher->id;
    }

    // Menghapus memakai aturan yang sama dengan mengubah.
    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}