@props(['id', 'title' => 'Confirmer la suppression', 'message' => 'Cette action est définitive.', 'action'])

<dialog id="{{ $id }}" class="rounded-2xl border border-outline-variant bg-surface p-0 text-on-surface shadow-[0_24px_64px_rgba(27,67,50,0.22)] backdrop:bg-forest-green/45">
    <form method="POST" action="{{ $action }}" class="w-[min(92vw,420px)] p-6">
        @csrf
        @method('DELETE')
        <h2 class="font-headline text-xl font-bold">{{ $title }}</h2>
        <p class="mt-2 text-sm text-on-surface-variant">{{ $message }}</p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" onclick="document.getElementById('{{ $id }}').close()" class="rounded-full border border-outline-variant px-4 py-2 text-sm font-semibold">Annuler</button>
            <button type="submit" class="rounded-full bg-error px-4 py-2 text-sm font-semibold text-on-primary">Supprimer</button>
        </div>
    </form>
</dialog>
