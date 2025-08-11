@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow p-6">
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold">Foglalások</h2>
    <div class="flex gap-2 text-sm">
      @foreach (['all'=>'Mind','pending'=>'Függőben','confirmed'=>'Visszaigazolt','cancelled'=>'Lemondott'] as $val=>$label)
        <button wire:click="setStatus('{{ $val }}')" class="px-3 py-1 rounded-xl border {{ $status===$val ? 'bg-gray-900 text-white' : '' }}">{{ $label }}</button>
      @endforeach
    </div>
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead>
        <tr class="text-left border-b">
          <th class="py-2">Dátum</th>
          <th>Szoba</th>
          <th>Vendég</th>
          <th>Időszak</th>
          <th>Összeg</th>
          <th>Státusz</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($bookings as $b)
          <tr class="border-b">
            <td class="py-2">{{ $b->created_at->format('Y.m.d H:i') }}</td>
            <td>{{ $b->room->name }}</td>
            <td>{{ $b->last_name }} {{ $b->first_name }} ({{ $b->email }})</td>
            <td>{{ $b->check_in->format('Y.m.d') }} → {{ $b->check_out->format('Y.m.d') }}</td>
            <td>{{ number_format($b->total_price,0,'',' ') }} Ft</td>
            <td>
              <span class="px-2 py-1 rounded text-xs {{
                $b->status==='confirmed'?'bg-emerald-100 text-emerald-700':($b->status==='cancelled'?'bg-red-100 text-red-700':'bg-amber-100 text-amber-700')
              }}">{{ $b->status }}</span>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $bookings->links() }}</div>
</div>
@endsection
