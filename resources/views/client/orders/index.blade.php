<x-app-layout>
    <div>
        <div class="max-w-7xl mx-auto">
             <h2 class="font-semibold text-2xl text-gray-800 leading-tight mb-6">
                Mes Commandes
            </h2>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($orders as $order)
                            <div class="border border-gray-200 rounded-lg p-5 hover:border-indigo-300 transition duration-150 shadow-sm">
                                <div class="flex justify-between items-center mb-4 border-b border-gray-100 pb-3">
                                    <div>
                                        <a href="{{ route('orders.show', $order->id_commande) }}" class="text-lg font-bold text-indigo-600 hover:text-indigo-800">
                                            Commande #{{ $order->id_commande }}
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">Passée le {{ \Carbon\Carbon::parse($order->date_commande)->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <span class="px-3 py-1 {{ $order->statusColor() }} text-xs font-bold rounded-full mb-2">
                                            {{ $order->statusLabel() }}
                                        </span>
                                        <a href="{{ route('orders.show', $order->id_commande) }}" class="text-sm text-indigo-600 hover:underline flex items-center">
                                            Voir les détails
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="text-gray-600 text-sm">
                                        {{ $order->orderItems->count() }} article(s)
                                    </div>
                                    <div class="font-bold text-xl text-gray-900">
                                        Total: {{ number_format($order->total, 2) }} MAD
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune commande</h3>
                            <p class="mt-1 text-sm text-gray-500">Vous n'avez pas encore passé de commande sur notre boutique.</p>
                            <div class="mt-6">
                                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Continuer mes achats
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
