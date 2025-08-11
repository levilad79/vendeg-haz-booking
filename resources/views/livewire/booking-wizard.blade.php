@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
  <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
    <div class="flex items-center gap-2 mb-4">
      <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-900 text-white">{{ $step }}</div>
      <h2 class="text-xl font-semibold">Foglalási adatok</h2>
    </div>

    @if (session('ok'))
      <div class="p-3 rounded bg-green-50 border border-green-200 mb-4">{{ session('ok') }}</div>
    @endif

    @if ($step === 1)
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium">Szoba</label>
          <select wire:model.live="room_id" class="mt-1 w-full border rounded-lg p-2">
            <option value="">Válassz szobát...</option>
            @foreach ($rooms as $r)
              <option value="{{ $r->id }}">{{ $r->name }} – {{ number_format($r->base_price,0,'',' ') }} Ft/éj</option>
            @endforeach
          </select>
          @error('room_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-sm font-medium">Érkezés</label>
            <input type="date" wire:model.live="check_in" class="mt-1 w-full border rounded-lg p-2" />
            @error('check_in')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium">Távozás</label>
            <input type="date" wire:model.live="check_out" class="mt-1 w-full border rounded-lg p-2" />
            @error('check_out')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium">Vendégek</label>
          <input type="number" min="1" wire:model.live="guests" class="mt-1 w-full border rounded-lg p-2" />
        </div>
      </div>

      <div class="mt-6 flex items-center justify-between">
        <p class="text-sm text-gray-600">Előzetes összeg: <strong>{{ number_format($total_price,0,'',' ') }} Ft</strong></p>
        <button wire:click="next" class="px-4 py-2 rounded-xl bg-gray-900 text-white">Tovább</button>
      </div>
    @elseif ($step === 2)
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium">Vezetéknév</label>
          <input type="text" wire:model.blur="last_name" class="mt-1 w-full border rounded-lg p-2" />
          @error('last_name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium">Keresztnév</label>
          <input type="text" wire:model.blur="first_name" class="mt-1 w-full border rounded-lg p-2" />
          @error('first_name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium">E‑mail</label>
          <input type="email" wire:model.blur="email" class="mt-1 w-full border rounded-lg p-2" />
          @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-medium">Telefon</label>
          <input type="text" wire:model.blur="phone" class="mt-1 w-full border rounded-lg p-2" />
        </div>
      </div>
      <div class="mt-6 flex items-center justify-between">
        <button wire:click="back" class="px-4 py-2 rounded-xl border">Vissza</button>
        <button wire:click="next" class="px-4 py-2 rounded-xl bg-gray-900 text-white">Tovább</button>
      </div>
    @elseif ($step === 3)
      <div class="space-y-2 text-sm">
        <p><strong>Szoba:</strong> {{ optional($rooms->firstWhere('id',$room_id))->name }}</p>
        <p><strong>Időszak:</strong> {{ $check_in }} → {{ $check_out }}</p>
        <p><strong>Vendégek:</strong> {{ $guests }}</p>
        <p><strong>Név:</strong> {{ $last_name }} {{ $first_name }}</p>
        <p><strong>E‑mail:</strong> {{ $email }}</p>
        <p class="pt-2 text-base">Végösszeg: <strong>{{ number_format($total_price,0,'',' ') }} Ft</strong></p>
      </div>
      <div class="mt-6 flex items-center justify-between">
        <button wire:click="back" class="px-4 py-2 rounded-xl border">Vissza</button>
        <button wire:click="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white">Foglalás elküldése</button>
      </div>
    @endif
  </div>

  <aside class="space-y-4">
    <div class="bg-white rounded-2xl shadow p-6">
      <h3 class="font-semibold mb-2">Információ</h3>
      <ul class="text-sm space-y-1 text-gray-600">
        <li>Bejelentkezés: 15:00 – 20:00</li>
        <li>Kijelentkezés: 08:00 – 10:00</li>
        <li>Lemondás: érkezés előtt 7 napig ingyenes</li>
      </ul>
    </div>
    @livewire('calendar.month', ['room_id' => $room_id])
  </aside>
</div>
@endsection
