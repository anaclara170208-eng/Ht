<?php

namespace App\Services;

use App\Models\Package;
use App\Models\Tour;
use App\Models\Room;
use Illuminate\Support\Collection;

class CartService
{
    const CART_SESSION_KEY = 'cart';

    /**
     * Adiciona um item ao carrinho.
     *
     * @param string $type Tipo do item (package, tour, room)
     * @param int $id ID do item
     * @param int $quantity Quantidade
     * @param array $options Opções adicionais (datas, etc.)
     * @return Collection
     */
    public function add(string $type, int $id, int $quantity = 1, array $options = []): Collection
    {
        $cart = $this->getCart();

        $item = [
            'type' => $type,
            'id' => $id,
            'quantity' => $quantity,
            'options' => $options,
        ];

        $cart->push($item);
        session()->put(self::CART_SESSION_KEY, $cart);

        return $cart;
    }

    /**
     * Remove um item do carrinho.
     *
     * @param int $index Índice do item no carrinho
     * @return Collection
     */
    public function remove(int $index): Collection
    {
        $cart = $this->getCart();
        $cart->splice($index, 1);
        session()->put(self::CART_SESSION_KEY, $cart);

        return $cart;
    }

    /**
     * Atualiza a quantidade de um item no carrinho.
     *
     * @param int $index Índice do item no carrinho
     * @param int $quantity Nova quantidade
     * @return Collection
     */
    public function updateQuantity(int $index, int $quantity): Collection
    {
        $cart = $this->getCart();
        if ($cart->has($index)) {
            $item = $cart->get($index);
            $item['quantity'] = $quantity;
            $cart->put($index, $item);
            session()->put(self::CART_SESSION_KEY, $cart);
        }

        return $cart;
    }

    /**
     * Limpa o carrinho.
     *
     * @return void
     */
    public function clear(): void
    {
        session()->forget(self::CART_SESSION_KEY);
    }

    /**
     * Retorna o conteúdo atual do carrinho.
     *
     * @return Collection
     */
    public function getCart(): Collection
    {
        return session()->get(self::CART_SESSION_KEY, collect());
    }

    /**
     * Calcula o total do carrinho.
     *
     * @return float
     */
    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getCart() as $item) {
            $price = 0;
            switch ($item['type']) {
                case 'package':
                    $entity = Package::find($item['id']);
                    if ($entity) {
                        $price = $entity->price;
                    }
                    break;
                case 'tour':
                    $entity = Tour::find($item['id']);
                    if ($entity) {
                        $price = $entity->price;
                    }
                    break;
                case 'room':
                    $entity = Room::find($item['id']);
                    if ($entity) {
                        $price = $entity->price_per_night * $item['options']['nights'];
                    }
                    break;
            }
            $total += $price * $item['quantity'];
        }
        return $total;
    }

    /**
     * Converte o carrinho em uma reserva.
     *
     * @param int $userId ID do usuário
     * @return Booking
     */
    public function convertCartToBooking(int $userId): Booking
    {
        // Implementar lógica para criar a reserva a partir do carrinho
        // Isso pode ser complexo e envolver a criação de múltiplos itens de reserva
        // Por enquanto, vamos retornar uma reserva de exemplo
        
        // Exemplo simplificado:
        $booking = Booking::create([
            'user_id' => $userId,
            'total_amount' => $this->getTotal(),
            'status' => 'pending',
            'payment_status' => 'pending',
            'customer_name' => auth()->user()->name ?? 'Convidado',
            'customer_email' => auth()->user()->email ?? 'convidado@example.com',
            'customer_phone' => auth()->user()->phone ?? null,
            'customer_document' => auth()->user()->cpf ?? null,
        ]);

        // Limpar o carrinho após a criação da reserva
        $this->clear();

        return $booking;
    }
}

