@props(['value', 'title', 'description', 'checked' => false])

<label class="block cursor-pointer rounded-xl border border-outline-variant bg-surface p-4 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary-container/30 has-[:checked]:ring-2 has-[:checked]:ring-primary-container">
    <div class="flex items-start gap-3">
        <input type="radio" name="role" value="{{ $value }}" @checked($checked) {{ $attributes->except('checked')->merge(['class' => 'mt-1 accent-[color:var(--color-primary)]']) }}>
        <span>
            <span class="block font-label text-sm font-semibold text-on-surface">{{ $title }}</span>
            <span class="mt-1 block text-sm leading-5 text-on-surface-variant">{{ $description }}</span>
        </span>
    </div>
</label>
