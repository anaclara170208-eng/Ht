<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Exibe o conteúdo do carrinho.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $cartItems = $this->cartService->getCart();
        $cartTotal = $this->cartService->getTotal();
        return view("cart.index", compact("cartItems", "cartTotal"));
    }

    /**
     * Adiciona um item ao carrinho.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add(Request $request)
    {
        $request->validate([
            "type" => "required|string|in:package,tour,room",
            "id" => "required|integer",
            "quantity" => "nullable|integer|min:1",
            "options" => "nullable|array",
        ]);

        $this->cartService->add(
            $request->input("type"),
            $request->input("id"),
            $request->input("quantity", 1),
            $request->input("options", [])
        );

        return redirect()->route("cart.index")->with("success", "Item adicionado ao carrinho!");
    }

    /**
     * Remove um item do carrinho.
     *
     * @param int $index
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remove(int $index)
    {
        $this->cartService->remove($index);
        return redirect()->route("cart.index")->with("success", "Item removido do carrinho!");
    }

    /**
     * Atualiza a quantidade de um item no carrinho.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $index
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateQuantity(Request $request, int $index)
    {
        $request->validate([
            "quantity" => "required|integer|min:1",
        ]);

        $this->cartService->updateQuantity($index, $request->input("quantity"));
        return redirect()->route("cart.index")->with("success", "Quantidade atualizada!");
    }

    /**
     * Limpa o carrinho.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clear()
    {
        $this->cartService->clear();
        return redirect()->route("cart.index")->with("success", "Carrinho limpo!");
    }

    /**
     * Finaliza a compra e cria uma reserva.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function checkout(Request $request)
    {
        if ($this->cartService->getCart()->isEmpty()) {
            return redirect()->route("cart.index")->with("error", "Seu carrinho está vazio!");
        }

        // Verifica se o usuário está logado
        if (!auth()->check()) {
            return redirect()->route("login")->with("error", "Você precisa estar logado para finalizar a compra.");
        }

        try {
            $booking = $this->cartService->convertCartToBooking(auth()->id());
            return redirect()->route("payment.checkout", $booking->id)->with("success", "Reserva criada com sucesso! Prossiga para o pagamento.");
        } catch (\Exception $e) {
            return redirect()->route("cart.index")->with("error", "Erro ao finalizar a compra: " . $e->getMessage());
        }
    }
}
