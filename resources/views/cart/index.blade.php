@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Seu Carrinho de Compras</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if ($cartItems->isEmpty())
        <p class="text-gray-600">Seu carrinho está vazio. Adicione alguns passeios ou hospedagens!</p>
        <a href="/" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Voltar para a Página Inicial</a>
    @else
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Item</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipo</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantidade</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Preço Unitário</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Subtotal</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cartItems as $index => $item)
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <div class="flex items-center">
                                    <div class="ml-3">
                                        <p class="text-gray-900 whitespace-no-wrap">
                                            {{ $item['type'] == 'package' ? \App\Models\Package::find($item['id'])->name : '' }}
                                            {{ $item['type'] == 'tour' ? \App\Models\Tour::find($item['id'])->name : '' }}
                                            {{ $item['type'] == 'room' ? \App\Models\Room::find($item['id'])->name . ' (' . \App\Models\Hotel::find(\App\Models\Room::find($item['id'])->hotel_id)->name . ')' : '' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">{{ ucfirst($item['type']) }}</p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <form action="{{ route('cart.updateQuantity', $index) }}" method="POST" class="flex items-center">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 form-input rounded-md shadow-sm mt-1 block" onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    @php
                                        $price = 0;
                                        if ($item['type'] == 'package') {
                                            $entity = \App\Models\Package::find($item['id']);
                                            if ($entity) $price = $entity->price;
                                        } elseif ($item['type'] == 'tour') {
                                            $entity = \App\Models\Tour::find($item['id']);
                                            if ($entity) $price = $entity->price;
                                        } elseif ($item['type'] == 'room') {
                                            $entity = \App\Models\Room::find($item['id']);
                                            if ($entity) $price = $entity->price_per_night * ($item['options']['nights'] ?? 1);
                                        }
                                    @endphp
                                    R$ {{ number_format($price, 2, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    R$ {{ number_format($price * $item['quantity'], 2, ',', '.') }}
                                </p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                                <form action="{{ route('cart.remove', $index) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900">Remover</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-5 py-5 bg-white border-t flex flex-col xs:flex-row items-center xs:justify-between">
                <span class="text-xl font-bold text-gray-900">Total: R$ {{ number_format($cartTotal, 2, ',', '.') }}</span>
                <div class="mt-3 xs:mt-0">
                    <form action="{{ route('cart.clear') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">Limpar Carrinho</button>
                    </form>
                    <form action="{{ route('cart.checkout') }}" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Finalizar Compra</button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection


