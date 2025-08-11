<div class="bg-white rounded-2xl shadow p-4">
  <div class="flex items-center justify-between mb-3">
    <div class="flex items-center gap-3">
      <h3 class="text-lg font-semibold">Naptár</h3>
      <select wire:model.live="room_id" class="border rounded-lg p-1 text-sm">
        @foreach(\App\Models\Room::orderBy('name')->get() as $r)
          <option value="{{ $r->id }}">{{ $r->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="flex items-center gap-2">
      <button wire:click="prev" class="px-2 py-1 border rounded">◀</button>
      <span class="text-sm font-medium">
        {{ \Illuminate\Support\Carbon::create($year,$month,1)->translatedFormat('Y. F') }}
      </span>
      <button wire:click="next" class="px-2 py-1 border rounded">▶</button>
    </div>
  </div>

  <div class="grid grid-cols-7 text-xs font-medium text-gray-600 mb-1">
    @foreach(['H','K','Sze','Cs','P','Szo','V'] as $wd)
      <div class="p-2 text-center">{{ $wd }}</div>
    @endforeach
  </div>

  <div class="grid grid-cols-7 gap-[1px] bg-gray-200 rounded-xl overflow-hidden">
    @foreach ($weeks as $week)
      @foreach ($week as $day)
        @php($status = $this->dayStatus($day))
        <div class="min-h-16 p-2 {{
          $status==='booked' ? 'bg-red-100' : ($status==='blackout' ? 'bg-amber-100' : ($status==='past' ? 'bg-gray-100 text-gray-400' : 'bg-emerald-50'))
        }}">
          <div class="text-[11px] font-medium">{{ $day->day }}</div>
        </div>
      @endforeach
    @endforeach
  </div>

  <div class="flex flex-wrap gap-3 text-xs text-gray-600 mt-3">
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 inline-block rounded bg-emerald-50 border"></span> Szabad</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 inline-block rounded bg-red-100 border"></span> Foglalt</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 inline-block rounded bg-amber-100 border"></span> Lezárt</span>
    <span class="inline-flex items-center gap-1"><span class="w-3 h-3 inline-block rounded bg-gray-100 border"></span> Múlt</span>
  </div>
</div>
