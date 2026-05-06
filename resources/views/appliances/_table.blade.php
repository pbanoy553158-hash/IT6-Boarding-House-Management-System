<div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">
                <th class="px-8 py-4">ID</th>
                <th class="px-6 py-4">Appliance Description</th>
                <th class="px-6 py-4 text-center">Monthly Rate</th>
                <th class="px-8 py-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @forelse($appliances as $item)
            <tr class="hover:bg-slate-50/50 transition-colors group">
                <td class="px-8 py-4 text-xs font-bold text-slate-400">#{{ $item->appliance_id }}</td>
                <td class="px-6 py-4">
                    <span class="font-bold text-slate-800 text-sm uppercase tracking-tight">{{ $item->item_name }}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="inline-flex items-center px-3 py-1 bg-blue-50 text-[#2563eb] rounded-full text-xs font-black">
                        ₱{{ number_format($item->monthly_fee, 2) }}
                    </div>
                </td>
                <td class="px-8 py-4 text-right">
                    <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        {{-- Edit Button --}}
                        <button onclick='openEditModal({!! json_encode($item) !!})' 
                                class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        
                        {{-- Delete Action --}}
                        <form action="{{ route('appliances.destroy', $item->appliance_id) }}" method="POST" onsubmit="return confirm('Remove this from the catalog?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="py-20 text-center">
                    <div class="flex flex-col items-center">
                        <div class="bg-slate-100 p-4 rounded-full mb-4">
                            <i data-lucide="search-x" class="w-8 h-8 text-slate-400"></i>
                        </div>
                        <p class="text-slate-400 font-bold uppercase text-xs tracking-widest">No appliances found</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    {{-- Pagination --}}
    @if($appliances->hasPages())
    <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-100">
        {{ $appliances->links() }}
    </div>
    @endif
</div>