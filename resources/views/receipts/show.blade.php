<x-layout>
    <x-slot:title>Library Receipt #{{ $borrowing->id }}</x-slot:title>

    <div class="max-w-2xl mx-auto my-6">
        
        <!-- Print Button & Navigation (Hidden on print) -->
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ route('borrowings.history') }}" class="text-xs text-slate-400 hover:text-white flex items-center">
                ← Back to My Borrowings
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 flex items-center space-x-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print / Download PDF Receipt</span>
            </button>
        </div>

        <!-- Official Printable Document -->
        <div class="bg-white text-slate-900 rounded-2xl p-8 shadow-2xl border border-slate-200 print:shadow-none print:border-none print:p-0">
            
            <!-- Receipt Header -->
            <div class="flex justify-between items-start border-b-2 border-slate-900 pb-6 mb-6">
                <div>
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-black text-sm">
                            LC
                        </div>
                        <h1 class="text-2xl font-bold font-heading text-slate-900">LIBRARY</h1>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 font-medium">Department of Computer Science</p>
                    <p class="text-[11px] text-slate-500">Official Book Borrowing & Payment Receipt</p>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold uppercase tracking-wider">
                        Receipt #{{ str_pad($borrowing->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                    <div class="text-xs text-slate-500 mt-2">Issued: {{ now()->format('M d, Y') }}</div>
                </div>
            </div>

            <!-- Student Info & Status Banner -->
            <div class="grid grid-cols-2 gap-6 bg-slate-50 p-4 rounded-xl border border-slate-200 mb-6 text-xs">
                <div>
                    <div class="text-slate-500 uppercase tracking-wider font-semibold text-[10px]">Student Information</div>
                    <div class="font-bold text-sm text-slate-900 mt-1">{{ $borrowing->user->name }}</div>
                    <div class="text-slate-700 font-medium">Student ID: <span class="font-mono font-bold">{{ $borrowing->user->student_id ?? 'N/A' }}</span></div>
                    <div class="text-slate-600">{{ $borrowing->user->email }}</div>
                </div>
                <div>
                    <div class="text-slate-500 uppercase tracking-wider font-semibold text-[10px]">Borrowing Status</div>
                    <div class="mt-1">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                            @if($borrowing->status === 'approved') bg-emerald-100 text-emerald-800
                            @elseif($borrowing->status === 'returned') bg-blue-100 text-blue-800
                            @else bg-slate-200 text-slate-800 @endif">
                            {{ $borrowing->status }}
                        </span>
                    </div>
                    @if($borrowing->approver)
                        <div class="text-[11px] text-slate-500 mt-2">Approved by Librarian: {{ $borrowing->approver->name }}</div>
                    @endif
                </div>
            </div>

            <!-- Itemized Table -->
            <div class="mb-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Borrowed Book Particulars</h3>
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white font-semibold">
                            <th class="p-3 rounded-l-lg">Book Title / Author</th>
                            <th class="p-3">ISBN</th>
                            <th class="p-3">Borrow Date</th>
                            <th class="p-3 rounded-r-lg text-right">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr>
                            <td class="p-3">
                                <div class="font-bold text-slate-900 text-sm">{{ $borrowing->book->title }}</div>
                                <div class="text-slate-500">Category: {{ $borrowing->book->category->name }} | Author: {{ $borrowing->book->author }}</div>
                            </td>
                            <td class="p-3 font-mono text-slate-700">{{ $borrowing->book->isbn }}</td>
                            <td class="p-3 text-slate-700">{{ $borrowing->borrowed_at ? $borrowing->borrowed_at->format('M d, Y') : 'Pending' }}</td>
                            <td class="p-3 text-right font-bold text-slate-900">{{ $borrowing->due_at ? $borrowing->due_at->format('M d, Y') : '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Fine & Payment Section -->
            <div class="border-t-2 border-slate-200 pt-4 mb-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">Fine & PayWay Transaction Log</h3>
                
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Assessed Library Overdue Fine:</span>
                        <strong class="text-slate-900 font-mono text-sm">${{ number_format($borrowing->fine_amount, 2) }}</strong>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Fine Payment Status:</span>
                        <span class="font-bold uppercase px-2 py-0.5 rounded text-[11px] {{ $borrowing->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $borrowing->payment_status }}
                        </span>
                    </div>

                    @if($borrowing->payment)
                        <div class="pt-2 border-t border-slate-200 flex justify-between items-center text-[11px]">
                            <span class="text-slate-500">PayWay Transaction Ref:</span>
                            <span class="font-mono font-bold text-indigo-700">{{ $borrowing->payment->transaction_id }}</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px]">
                            <span class="text-slate-500">Payment Date & Method:</span>
                            <span class="text-slate-700">{{ $borrowing->payment->created_at->format('M d, Y H:i:s') }} ({{ strtoupper($borrowing->payment->payment_method) }})</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Footer & Signature Verification Stamp -->
            <div class="pt-6 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <div>
                    <p class="font-bold text-slate-800">Computer Science Department Library</p>
                    <p>Computer-generated official receipt. Valid without physical stamp.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-slate-100 border border-slate-300 rounded-lg p-1 mx-auto mb-1 flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=RUPP_RECEIPT_{{ $borrowing->id }}" alt="Verification QR" class="w-full h-full">
                    </div>
                    <span class="text-[9px] font-mono text-slate-400">VERIFIED OFFICIAL</span>
                </div>
            </div>

        </div>

    </div>
</x-layout>
