@extends('layouts.admin')

@section('title', 'Audit Logs — WeMailers Admin')
@section('heading', 'Security Audit Logs')

@section('content')
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-surface-border text-left text-sm">
                <thead class="bg-surface-light text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3.5">Action</th>
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">IP Address</th>
                        <th class="px-5 py-3.5">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-surface-light/50">
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-navy">{{ $log->action }}</td>
                            <td class="px-5 py-3.5 text-xs text-gray-700">{{ $log->user?->email ?? 'System' }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-500">{{ $log->ip_address ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-gray-500">{{ $log->created_at?->format('M j, Y · H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-500">
                                No security audit events recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-surface-border px-5 py-4">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
