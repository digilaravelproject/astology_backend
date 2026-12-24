@extends('admin.layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">SEO Redirect Manager (301 / 302 / 410)</h1>
        <p class="text-sm text-gray-500">Auto-populated whenever a slug changes in Admin, or add manual redirects below.</p>
    </div>
    <a href="{{ route('admin.seo.pages.index') }}" class="px-4 py-2 bg-white border rounded-lg text-sm font-semibold">← Back</a>
</div>

<form method="POST" action="{{ route('admin.seo.redirects.store') }}" class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
    @csrf
    <input type="text" name="from_path" required placeholder="old-path/here" class="border rounded-lg px-3 py-2 text-sm">
    <input type="text" name="to_path" required placeholder="/new-path/here" class="border rounded-lg px-3 py-2 text-sm">
    <select name="status_code" class="border rounded-lg px-3 py-2 text-sm">
        <option value="301">301 Permanent</option>
        <option value="302">302 Temporary</option>
        <option value="410">410 Gone</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold">Save Redirect</button>
</form>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr><th class="px-4 py-3">From Path</th><th class="px-4 py-3">To Path</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Hits</th><th class="px-4 py-3 text-right">Action</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse($redirects as $r)
            <tr>
                <td class="px-4 py-3 font-mono text-xs">/{{ $r->from_path }}</td>
                <td class="px-4 py-3 font-mono text-xs text-blue-600">{{ $r->to_path }}</td>
                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs font-bold bg-gray-100">{{ $r->status_code }}</span></td>
                <td class="px-4 py-3">{{ $r->hits }}</td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.seo.redirects.destroy', $r->id) }}" method="POST">@csrf @method('DELETE')
                        <button type="submit" class="text-red-600 text-xs hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No redirects yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $redirects->links() }}</div>
@endsection
