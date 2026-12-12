<footer class="bg-bmkg-blue text-white pt-12 pb-6 mt-16 border-t-4 border-bmkg-orange">
    <div class="container mx-auto px-4">
        <div class="text-center text-sm text-blue-300">
            <p class="font-bold text-white">{{ config('stasiun.nama') }}</p>
            @if (config('stasiun.alamat'))
                <p class="mt-1">{{ config('stasiun.alamat') }}</p>
            @endif
            <p class="mt-4">&copy; {{ date('Y') }} BMKG - Badan Meteorologi, Klimatologi, dan Geofisika.</p>
        </div>
    </div>
</footer>
