@extends('layouts.admin')

@section('title', 'Manage Blog Articles')

@section('content')
<div class="space-y-6" x-data="blogIndexApp()">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-slate-900 flex items-center">
                <i class="fa-solid fa-newspaper text-brandOrange-500 mr-2.5"></i> Blog & Editorial Articles
            </h1>
            <p class="text-xs text-slate-500 mt-1">Create, edit, curate, and optimize articles for SEO, GEO, and AI engines.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-brandOrange-500 hover:bg-brandOrange-600 text-white text-xs font-black shadow-md transition-all">
            <i class="fa-solid fa-plus mr-2"></i> Write New Article
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs">
        <form action="{{ route('admin.blogs.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-grow w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, keyword, or excerpt..." 
                       class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
            </div>

            <div class="w-full sm:w-48">
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-800 focus:outline-none focus:border-brandOrange-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>

            <div class="flex items-center space-x-2 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-bold rounded-xl transition-colors">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.blogs.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition-colors" title="Reset">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Blogs Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto w-full custom-scrollbar">
            <table class="w-full text-left text-xs text-slate-700 min-w-[750px]">
                <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Post Details</th>
                        <th class="py-3.5 px-4">Author</th>
                        <th class="py-3.5 px-4">Published Date</th>
                        <th class="py-3.5 px-4">Read Time</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($blogs as $blog)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-16 h-12 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-slate-900 line-clamp-1 text-sm hover:text-brandOrange-500 transition-colors">
                                            <a href="{{ route('admin.blogs.edit', $blog->id) }}">{{ $blog->title }}</a>
                                        </h4>
                                        <span class="text-[11px] text-slate-400 font-mono block mt-0.5 truncate">/blogs/{{ $blog->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                {{ $blog->author->name ?? 'Editorial Team' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap text-slate-600">
                                {{ $blog->published_at ? $blog->published_at->format('d M Y') : 'Draft' }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap text-slate-500">
                                <i class="fa-regular fa-clock mr-1 text-slate-400"></i> {{ $blog->reading_time }} min
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <button type="button" 
                                        @click="toggleStatus({{ $blog->id }}, $event)"
                                        id="status-btn-{{ $blog->id }}"
                                        class="px-3 py-1 rounded-full text-[10px] font-black uppercase transition-all {{ $blog->status === 'active' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-300 hover:bg-slate-200' }}"
                                        title="Click to toggle Active / Inactive">
                                    <i class="fa-solid fa-circle text-[8px] mr-1 {{ $blog->status === 'active' ? 'text-emerald-500' : 'text-slate-400' }}"></i>
                                    <span id="status-text-{{ $blog->id }}">{{ ucfirst($blog->status) }}</span>
                                </button>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap space-x-2">
                                @if($blog->status === 'active')
                                    <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="p-2 rounded-xl text-slate-400 hover:text-brandOrange-500 hover:bg-slate-100 transition-colors inline-block" title="View Public Post">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="p-2 rounded-xl text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-block" title="Edit Article">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="inline-block" onsubmit="return confirmDelete(event, this);">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Article">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-newspaper text-3xl mb-2 text-slate-300 block"></i>
                                No blog posts found. Click "Write New Article" to create your first SEO-optimized post!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($blogs->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
    function blogIndexApp() {
        return {
            async toggleStatus(id, event) {
                const btn = document.getElementById(`status-btn-${id}`);
                const text = document.getElementById(`status-text-${id}`);
                
                try {
                    const res = await axios.post(`/admin/blogs/${id}/toggle-status`);
                    if (res.data.success) {
                        const isAct = res.data.status === 'active';
                        text.innerText = res.data.badge_text;
                        
                        if (isAct) {
                            btn.className = "px-3 py-1 rounded-full text-[10px] font-black uppercase transition-all bg-emerald-100 text-emerald-800 border border-emerald-300 hover:bg-emerald-200";
                            btn.innerHTML = `<i class="fa-solid fa-circle text-[8px] mr-1 text-emerald-500"></i><span id="status-text-${id}">Active</span>`;
                        } else {
                            btn.className = "px-3 py-1 rounded-full text-[10px] font-black uppercase transition-all bg-slate-100 text-slate-600 border border-slate-300 hover:bg-slate-200";
                            btn.innerHTML = `<i class="fa-solid fa-circle text-[8px] mr-1 text-slate-400"></i><span id="status-text-${id}">Inactive</span>`;
                        }

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: res.data.message,
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to update article status.'
                    });
                }
            }
        }
    }

    function confirmDelete(e, form) {
        e.preventDefault();
        Swal.fire({
            title: 'Delete this article?',
            text: 'This action cannot be undone and will permanently remove the blog post and its image.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f24e00',
            cancelButtonColor: '#0f172a',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endpush
@endsection
