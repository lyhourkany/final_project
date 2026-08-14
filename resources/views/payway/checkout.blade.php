<x-layout>
    <x-slot:title>PayWay Fee Checkout - Library System</x-slot:title>

    <div class="max-w-xl mx-auto my-6">
        
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-t-xl p-6 text-white shadow-sm flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center font-black text-red-600 text-xl shadow-sm">
                    ABA
                </div>
                <div>
                    <h2 class="text-xl font-bold font-heading">ABA PayWay Gateway</h2>
                    <p class="text-xs text-red-100 opacity-90">Library Borrowing Fee & Fine Payment</p>
                </div>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-xs font-semibold backdrop-blur">SANDBOX LIVE</span>
        </div>

        <!-- Invoice Body -->
        <div class="bg-white border-x border-b border-slate-200 rounded-b-xl p-8 shadow-sm space-y-6">
            
            <!-- Amount Card -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-center">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Amount Due</div>
                <div class="text-4xl font-extrabold text-slate-900 font-heading mt-1">${{ number_format($borrowing->fine_amount, 2) }}</div>
                <div class="text-xs text-slate-500 mt-1">Transaction Ref: <span class="font-mono text-blue-600 font-semibold">{{ $tranId }}</span></div>
            </div>

            <!-- Invoice Particulars -->
            <div class="space-y-2 text-xs border-y border-slate-200 py-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">Student Name:</span>
                    <strong class="text-slate-900">{{ $borrowing->user->name }} ({{ $borrowing->user->student_id ?? 'N/A' }})</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Book Title:</span>
                    <strong class="text-slate-800">{{ $borrowing->book->title }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Borrowing Status:</span>
                    <strong class="text-emerald-600 uppercase">Approved (Payment Pending)</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Due Date:</span>
                    <strong class="text-slate-800">{{ $borrowing->due_at ? $borrowing->due_at->format('M d, Y') : 'N/A' }}</strong>
                </div>
            </div>

            <!-- Payment Options -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-3">Select Payment Method</label>
                
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <!-- Option 1: ABA KHQR -->
                    <label class="relative flex flex-col items-center justify-center p-4 bg-white border-2 border-red-600 rounded-xl cursor-pointer hover:bg-slate-50 transition shadow-sm">
                        <input type="radio" name="payment_option_choice" value="abapay_khqr" checked class="payment_option_radio sr-only">
                        <svg class="w-8 h-8 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        <span class="text-xs font-bold text-slate-900">ABA Pay / KHQR</span>
                        <span class="text-[10px] text-slate-500 mt-0.5">ABA Mobile App</span>
                    </label>

                    <!-- Option 2: Cards -->
                    <label class="relative flex flex-col items-center justify-center p-4 bg-white border border-slate-300 rounded-xl cursor-pointer hover:bg-slate-50 transition shadow-sm">
                        <input type="radio" name="payment_option_choice" value="cards" class="payment_option_radio sr-only">
                        <svg class="w-8 h-8 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-xs font-bold text-slate-900">Visa / Mastercard</span>
                        <span class="text-[10px] text-slate-500 mt-0.5">Credit / Debit Card</span>
                    </label>
                </div>

                <!-- Hidden Form required by ABA PayWay JavaScript SDK -->
                <form method="POST" target="aba_webservice" action="{{ $api_url }}" id="aba_merchant_request">
                    @csrf
                    <input type="hidden" name="hash" value="{{ $hash }}" id="hash" />
                    <input type="hidden" name="tran_id" value="{{ $tranId }}" id="tran_id" />
                    <input type="hidden" name="amount" value="{{ $amount }}" id="amount" />
                    <input type="hidden" name="payment_option" value="{{ $payment_option }}" id="payment_option" />
                    <input type="hidden" name="merchant_id" value="{{ $merchant_id }}" id="merchant_id" />
                    <input type="hidden" name="req_time" value="{{ $req_time }}" id="req_time" />
                    <input type="hidden" name="continue_success_url" value="{{ $continue_success_url }}" id="continue_success_url" />
                    <input type="hidden" name="currency" value="{{ $currency }}" id="currency" />
                </form>

                <!-- Primary Action: Launch ABA PayWay Modal -->
                <button type="button" id="checkout_button" class="w-full py-3.5 bg-red-600 hover:bg-red-700 font-bold text-white text-sm rounded-lg shadow-sm transition flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Checkout Now via ABA PayWay (${{ number_format($borrowing->fine_amount, 2) }})</span>
                </button>

                <!-- Sandbox Direct Verification Option -->
                <form method="GET" action="{{ route('payway.check', $borrowing->id) }}" class="mt-3">
                    <input type="hidden" name="tran_id" value="{{ $tranId }}">
                    <input type="hidden" name="status" value="APPROVED">
                    <button type="submit" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-xs rounded-lg border border-slate-300 transition">
                        Check / Confirm Payment Status
                    </button>
                </form>

            </div>

            <div class="text-center pt-2">
                <a href="{{ route('borrowings.history') }}" class="text-xs text-slate-500 hover:text-slate-800">Cancel & Return to Borrowings</a>
            </div>

        </div>

    </div>

    <!-- ABA PayWay JavaScript Integration -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.payway.com.kh/plugins/checkout2-0.js"></script>

    <script>
        $(document).ready(function () {
            $('.payment_option_radio').change(function () {
                $('.payment_option_radio').closest('label').removeClass('border-2 border-red-600').addClass('border border-slate-300');
                $(this).closest('label').removeClass('border border-slate-300').addClass('border-2 border-red-600');
            });

            $('#checkout_button').click(function () {
                var selectedOption = $('.payment_option_radio:checked').val();
                if (selectedOption) {
                    $('#payment_option').val(selectedOption);
                }
                AbaPayway.checkout();
            });
        });
    </script>
</x-layout>
