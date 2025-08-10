@extends("layouts.app")

@section("content")
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Confirmação de Pagamento</h1>

    <div class="bg-white shadow-md rounded-lg p-6 mb-6 text-center">
        @if ($payment->status === 'paid')
            <svg class="mx-auto h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h2 class="text-2xl font-semibold mt-4 mb-2 text-green-600">Pagamento Aprovado!</h2>
            <p class="text-gray-700 mb-4">Sua reserva foi confirmada com sucesso.</p>
        @else
            <svg class="mx-auto h-16 w-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h2 class="text-2xl font-semibold mt-4 mb-2 text-red-600">Pagamento Pendente ou Falhou</h2>
            <p class="text-gray-700 mb-4">Seu pagamento ainda não foi aprovado ou ocorreu um erro. Por favor, verifique o status ou tente novamente.</p>
        @endif

        <p class="text-gray-700 mb-2"><strong>ID do Pagamento:</strong> {{ $payment->id }}</p>
        <p class="text-gray-700 mb-2"><strong>Valor:</strong> R$ {{ number_format($payment->amount, 2, ",", ".") }}</p>
        <p class="text-gray-700 mb-2"><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
        @if ($payment->paid_at)
            <p class="text-gray-700 mb-2"><strong>Data do Pagamento:</strong> {{ \Carbon\Carbon::parse($payment->paid_at)->format("d/m/Y H:i:s") }}</p>
        @endif
        <p class="text-gray-700 mb-2"><strong>Reserva Associada:</strong> #{{ $payment->booking->id }}</p>

        <a href="/" class="mt-6 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Voltar para a Página Inicial</a>
    </div>
</div>
@endsection


