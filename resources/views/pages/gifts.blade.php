@extends('layouts.frontend')

@section('content')
<div class="flex flex-col">
    <section class="section-gutter border-b border-neutral-200">
        <div class="container-tight space-y-4">
            <h1 class="font-heading text-5xl md:text-6xl">Gift Us</h1>
            <p class="text-lg text-neutral-600">
                Bless our union in any way you choose
            </p>
        </div>
    </section>

    <section class="section-gutter">
        <div class="container-tight space-y-12">
            {{-- Bank Transfer Accounts --}}
            @php
                $bankAccounts = \App\Models\GiftAccount::enabled()->get();
                $giftLinks = \App\Models\GiftLink::enabled()->get();
                $settings = \App\Models\Setting::current();
            @endphp

            @if ($settings->gift_bank_transfer_enabled && $bankAccounts->isNotEmpty())
                <div class="space-y-6">
                    <h2 class="font-heading text-2xl">Bank Transfer</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($bankAccounts as $account)
                            <div class="border border-neutral-200 p-6 space-y-3">
                                @if ($account->label)
                                    <h3 class="font-medium">{{ $account->label }}</h3>
                                @endif
                                <div class="text-sm space-y-2 text-neutral-700">
                                    <p><strong>Account Name:</strong> {{ $account->account_name }}</p>
                                    <p><strong>Account Number:</strong> {{ $account->account_number }}</p>
                                    <p><strong>Bank:</strong> {{ $account->bank_name }}</p>
                                    <p><strong>Currency:</strong> {{ $account->currency }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Online Gifts (Paystack/Flutterwave) --}}
            @if ($settings->gift_paystack_enabled || $settings->gift_flutterwave_enabled)
                <div class="space-y-6 border-t border-neutral-200 pt-8">
                    <h2 class="font-heading text-2xl">Online Gift</h2>
                    <div class="max-w-md space-y-4">
                        <div>
                            <label class="block text-sm text-neutral-600 mb-1">Gift Amount</label>
                            <input type="number" placeholder="Enter amount" class="w-full border border-neutral-300 px-3 py-2.5 text-base focus:outline-none focus:border-neutral-800">
                        </div>

                        @if ($settings->gift_paystack_enabled)
                            <button class="w-full bg-primary text-white px-6 py-3 text-sm hover:bg-primary/90 transition-colors">
                                Pay with Paystack
                            </button>
                        @endif

                        @if ($settings->gift_flutterwave_enabled)
                            <button class="w-full bg-secondary text-white px-6 py-3 text-sm hover:bg-secondary/90 transition-colors">
                                Pay with Flutterwave
                            </button>
                        @endif
                    </div>
                </div>
            @endif

            {{-- External Gift Links --}}
            @if ($settings->gift_links_enabled && $giftLinks->isNotEmpty())
                <div class="space-y-6 border-t border-neutral-200 pt-8">
                    <h2 class="font-heading text-2xl">Gift Registries</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($giftLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                class="block p-4 border border-neutral-200 hover:border-primary hover:bg-primary/5 transition-colors text-center">
                                <p class="text-sm font-medium">{{ $link->label }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection