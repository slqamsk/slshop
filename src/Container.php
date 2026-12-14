<?php
declare(strict_types=1);
namespace App;

use App\Repository\CartRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use App\Repository\VerificationCodeRepository;
use App\Service\AuthService;
use App\Service\CartService;
use App\Service\CatalogService;
use App\Service\CheckoutService;
use App\Service\VerificationService;

class Container
{
    private static ?self $instance = null;
    private array $cache = [];

    public static function get(): self { return self::$instance ??= new self(); }

    public function userRepo(): UserRepository
    { return $this->cache[__FUNCTION__] ??= new UserRepository(db()); }

    public function productRepo(): ProductRepository
    { return $this->cache[__FUNCTION__] ??= new ProductRepository(db()); }

    public function cartRepo(): CartRepository
    { return $this->cache[__FUNCTION__] ??= new CartRepository(db()); }

    public function orderRepo(): OrderRepository
    { return $this->cache[__FUNCTION__] ??= new OrderRepository(db()); }

    public function codeRepo(): VerificationCodeRepository
    { return $this->cache[__FUNCTION__] ??= new VerificationCodeRepository(db()); }

    public function verificationService(): VerificationService
    { return $this->cache[__FUNCTION__] ??= new VerificationService($this->codeRepo()); }

    public function authService(): AuthService
    { return $this->cache[__FUNCTION__] ??= new AuthService($this->userRepo(), $this->verificationService()); }

    public function catalogService(): CatalogService
    { return $this->cache[__FUNCTION__] ??= new CatalogService($this->productRepo()); }

    public function cartService(): CartService
    { return $this->cache[__FUNCTION__] ??= new CartService($this->cartRepo(), $this->productRepo()); }

    public function checkoutService(): CheckoutService
    { return $this->cache[__FUNCTION__] ??= new CheckoutService(
        db(), $this->cartRepo(), $this->productRepo(), $this->orderRepo()
    ); }
}