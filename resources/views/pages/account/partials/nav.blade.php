<aside class="rounded-2xl border border-ivory-deep bg-white p-5 shadow-card space-y-1.5 text-sm">
    <a href="{{ route('account.dashboard') }}" class="block rounded-xl px-4 py-2.5 font-medium {{ request()->routeIs('account.dashboard') ? 'bg-celestial text-white' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}">
        Overview &amp; Profile
    </a>
    <a href="{{ route('account.orders') }}" class="block rounded-xl px-4 py-2.5 font-medium {{ request()->routeIs('account.orders*') ? 'bg-celestial text-white' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}">
        My Orders
    </a>
    <a href="{{ route('account.transactions') }}" class="block rounded-xl px-4 py-2.5 font-medium {{ request()->routeIs('account.transactions*') ? 'bg-celestial text-white' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}">
        My Transactions
    </a>
    <a href="{{ route('account.addresses') }}" class="block rounded-xl px-4 py-2.5 font-medium {{ request()->routeIs('account.addresses*') ? 'bg-celestial text-white' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}">
        Address Book
    </a>
    <a href="{{ route('wishlist.index') }}" class="block rounded-xl px-4 py-2.5 font-medium {{ request()->routeIs('wishlist.*') ? 'bg-celestial text-white' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}">
        Saved Wishlist
    </a>
    <form method="POST" action="{{ route('logout') }}" class="pt-3 border-t border-ivory-deep">
        @csrf
        <button type="submit" class="w-full text-left rounded-xl px-4 py-2.5 font-medium text-red-600 hover:bg-red-50 transition">
            Sign Out
        </button>
    </form>
</aside>
