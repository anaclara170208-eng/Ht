@extends("layouts.app")

@section("content")
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Finalizar Compra - Pagamento PIX</h1>

    @if (session("success"))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session("success") }}</span>
        </div>
    @endif

    @if (session("error"))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session("error") }}</span>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6 mb-6">
        <h2 class="text-2xl font-semibold mb-4">Detalhes da Reserva #{{ $booking->id }}</h2>
        <p class="text-gray-700 mb-2"><strong>Valor Total:</strong> R$ {{ number_format($booking->total_amount, 2, ",", ".") }}</p>
        <p class="text-gray-700 mb-2"><strong>Status da Reserva:</strong> {{ ucfirst($booking->status) }}</p>
        <p class="text-gray-700 mb-2"><strong>Status do Pagamento:</strong> {{ ucfirst($booking->payment_status) }}</p>
        <p class="text-gray-700 mb-2"><strong>Cliente:</strong> {{ $booking->customer_name }}</p>
        <p class="text-gray-700 mb-2"><strong>Email:</strong> {{ $booking->customer_email }}</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Escolha o Gateway PIX</h2>
        <form id="pix-payment-form" action="{{ route("payment.generatePix", $booking->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="gateway" class="block text-gray-700 text-sm font-bold mb-2">Gateway de Pagamento:</label>
                <select name="gateway" id="gateway" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="digitopay">DigitoPay</option>
                    <option value="bspay">BsPay</option>
                    <option value="pixup">Pixup</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Gerar PIX
            </button>
        </form>

        <div id="pix-info" class="mt-8 hidden">
            <h2 class="text-2xl font-semibold mb-4">Informações para Pagamento PIX</h2>
            <div class="flex flex-col items-center">
                <p class="text-gray-700 mb-4">Escaneie o QR Code ou use o código copia e cola para pagar:</p>
                <div id="qr-code-container" class="mb-4">
                    <!-- QR Code será inserido aqui -->
                </div>
                <div class="mb-4 w-full">
                    <label for="pix-code" class="block text-gray-700 text-sm font-bold mb-2">Código PIX Copia e Cola:</label>
                    <textarea id="pix-code" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" rows="4" readonly></textarea>
                    <button onclick="copyPixCode()" class="mt-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Copiar Código</button>
                </div>
                <p class="text-gray-600 text-sm">O pagamento será confirmado automaticamente após a aprovação.</p>
                <a id="confirmation-link" href="#" class="mt-4 inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded hidden">Ver Confirmação</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("pix-payment-form").addEventListener("submit", async function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const bookingId = "{{ $booking->id }}";
        const url = `/payment/generate-pix/${bookingId}`;

        try {
            const response = await fetch(url, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector("meta[name=\"csrf-token\"]").getAttribute("content"),
                },
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById("qr-code-container").innerHTML = `<img src="data:image/png;base64,${data.payment.qr_code}" alt="QR Code PIX">`;
                document.getElementById("pix-code").value = data.payment.pix_code;
                document.getElementById("pix-info").classList.remove("hidden");
                document.getElementById("confirmation-link").href = `/payment/confirmation/${data.payment.id}`;
                document.getElementById("confirmation-link").classList.remove("hidden");

                // Iniciar verificação de status a cada 5 segundos
                const checkStatusInterval = setInterval(async () => {
                    const statusResponse = await fetch(`/payment/check-status/${data.payment.id}`);
                    const statusData = await statusResponse.json();

                    if (statusData.success && statusData.payment.status === "paid") {
                        clearInterval(checkStatusInterval);
                        alert("Pagamento aprovado!");
                        window.location.href = `/payment/confirmation/${statusData.payment.id}`;
                    }
                }, 5000);

            } else {
                alert("Erro ao gerar PIX: " + data.message);
            }
        } catch (error) {
            console.error("Erro na requisição: ", error);
            alert("Ocorreu um erro ao processar sua solicitação.");
        }
    });

    function copyPixCode() {
        const pixCode = document.getElementById("pix-code");
        pixCode.select();
        pixCode.setSelectionRange(0, 99999); /* For mobile devices */
        document.execCommand("copy");
        alert("Código PIX copiado!");
    }
</script>
@endsection


