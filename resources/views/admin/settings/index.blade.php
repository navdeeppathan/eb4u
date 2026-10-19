@extends('layouts.admin')

@section('title', 'UK Store & Rental Payment Settings')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-5 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wider">Store & Rental Controls</h2>
        <p class="text-xs text-slate-500 mt-0.5">Configure default rental security deposits, overdue late fees, and official store contact info.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 text-xs">
        @csrf

        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider pb-2 border-b">E-Bike Rental Payment Controls</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Default Security Deposit (£)</label>
                <input type="number" step="0.01" name="default_security_deposit" value="{{ $settings['default_security_deposit'] }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 font-black text-slate-900 focus:ring-2 focus:ring-brandOrange-500">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Late Fee Charged Per Day (£)</label>
                <input type="number" step="0.01" name="default_late_fee_per_day" value="{{ $settings['default_late_fee_per_day'] }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 font-bold text-rose-600 focus:ring-2 focus:ring-brandOrange-500">
            </div>
        </div>

        <div class="pt-4 border-t space-y-4">
            <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider pb-2">UK Store Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Store Name</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 font-bold text-slate-900 focus:ring-2 focus:ring-brandOrange-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Store Phone</label>
                    <input type="text" name="store_phone" value="{{ $settings['store_phone'] }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 font-bold text-slate-900 focus:ring-2 focus:ring-brandOrange-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Store Address</label>
                    <input type="text" name="store_address" value="{{ $settings['store_address'] }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 font-semibold text-slate-900 focus:ring-2 focus:ring-brandOrange-500">
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-slate-100">
            <button type="submit" class="w-full sm:w-auto py-3 px-7 bg-brandOrange-500 hover:bg-brandOrange-600 text-white font-black rounded-xl shadow-md uppercase transition-all">Save Settings</button>
        </div>
    </form>
</div>
@endsection
