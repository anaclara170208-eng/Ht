@extends('layouts.app')

@section('title', 'Início - Sistema de Turismo')
@section('description', 'Descubra os melhores pacotes de turismo, hotéis e passeios. Sua próxima aventura começa aqui!')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Sua Próxima Aventura
                <span class="block text-secondary-400">Começa Aqui</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                Descubra pacotes incríveis, hotéis confortáveis e experiências inesquecíveis. 
                Tudo em um só lugar, com o melhor preço garantido.
            </p>
            
            <!-- Search Form -->
            <div class="bg-white rounded-lg shadow-lg p-6 max-w-4xl mx-auto">
                <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <div>
                        <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">Destino</label>
                        <input type="text" id="destination" name="destination" placeholder="Para onde vamos?" 
                               class="input text-gray-900">
                    </div>
                    <div>
                        <label for="checkin" class="block text-sm font-medium text-gray-700 mb-1">Check-in</label>
                        <input type="date" id="checkin" name="checkin" 
                               class="input text-gray-900" min="{{ date('Y-m-d') }}">
                    </div>
                    <div>
                        <label for="guests" class="block text-sm font-medium text-gray-700 mb-1">Pessoas</label>
                        <select id="guests" name="guests" class="input text-gray-900">
                            <option value="1">1 pessoa</option>
                            <option value="2" selected>2 pessoas</option>
                            <option value="3">3 pessoas</option>
                            <option value="4">4 pessoas</option>
                            <option value="5+">5+ pessoas</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full h-11">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Buscar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
@if($featuredPackages->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Pacotes em Destaque</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Selecionamos os melhores pacotes para você viver experiências únicas
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredPackages as $package)
            <div class="card hover:shadow-xl transition-shadow duration-300">
                <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                    @if($package->photos && count($package->photos) > 0)
                        <img src="{{ $package->photos[0] }}" alt="{{ $package->title }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $package->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($package->description, 100) }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm text-gray-500">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $package->duration_days }} dias / {{ $package->duration_nights }} noites
                            </span>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-primary-600">
                                R$ {{ number_format($package->price_base, 2, ',', '.') }}
                            </div>
                            <div class="text-sm text-gray-500">por pessoa</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('packages.show', $package->slug) }}" 
                       class="btn-primary w-full text-center">
                        Ver Detalhes
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('packages.index') }}" class="btn-outline">
                Ver Todos os Pacotes
            </a>
        </div>
    </div>
</section>
@endif

<!-- Stats Section -->
<section class="py-16 bg-primary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">500+</div>
                <div class="text-primary-200">Pacotes Disponíveis</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">10k+</div>
                <div class="text-primary-200">Clientes Satisfeitos</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">50+</div>
                <div class="text-primary-200">Destinos</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">24/7</div>
                <div class="text-primary-200">Suporte</div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Packages -->
@if($latestPackages->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Novos Pacotes</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Confira os pacotes mais recentes adicionados à nossa plataforma
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestPackages as $package)
            <div class="card hover:shadow-lg transition-shadow duration-300">
                <div class="aspect-w-16 aspect-h-9 bg-gray-200">
                    @if($package->photos && count($package->photos) > 0)
                        <img src="{{ $package->photos[0] }}" alt="{{ $package->title }}" 
                             class="w-full h-32 object-cover">
                    @else
                        <div class="w-full h-32 bg-gradient-to-br from-secondary-400 to-secondary-600 flex items-center justify-center">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">{{ Str::limit($package->title, 40) }}</h3>
                    <div class="text-sm text-gray-500 mb-2">
                        {{ $package->duration_days }}d / {{ $package->duration_nights }}n
                    </div>
                    <div class="text-lg font-bold text-primary-600">
                        R$ {{ number_format($package->price_base, 2, ',', '.') }}
                    </div>
                    <a href="{{ route('packages.show', $package->slug) }}" 
                       class="btn-primary w-full text-center mt-3 text-sm">
                        Ver Mais
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Why Choose Us -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Por que Escolher a Gente?</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Oferecemos a melhor experiência em turismo com qualidade e segurança garantidas
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Qualidade Garantida</h3>
                <p class="text-gray-600">Todos os nossos parceiros são cuidadosamente selecionados para garantir a melhor experiência.</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Melhor Preço</h3>
                <p class="text-gray-600">Oferecemos os melhores preços do mercado com opções de pagamento flexíveis.</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Suporte 24/7</h3>
                <p class="text-gray-600">Nossa equipe está sempre disponível para ajudar você antes, durante e após sua viagem.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-secondary-600 to-secondary-800 text-white">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Pronto para Sua Próxima Aventura?</h2>
        <p class="text-xl mb-8">
            Cadastre-se agora e receba ofertas exclusivas diretamente no seu e-mail
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#" class="btn bg-white text-secondary-600 hover:bg-gray-100">
                Explorar Pacotes
            </a>
            <a href="#" class="btn border-2 border-white text-white hover:bg-white hover:text-secondary-600">
                Criar Conta Grátis
            </a>
        </div>
    </div>
</section>
@endsection

