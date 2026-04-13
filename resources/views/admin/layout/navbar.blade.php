<nav class="navbar navbar-expand-lg bg-primary navbar-dark">
<div class="container-fluid">
<a class="navbar-brand" href="#">Navbar</a>

<button class="navbar-toggler" type="button"
data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-between" id="navbarNavAltMarkup">
<div class="navbar-nav">
<a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
<a class="nav-link" href="{{ route('admin.hero.index') }}">Hero</a>
<a class="nav-link" href="{{ route('admin.category.index') }}">Categories</a>
<a class="nav-link" href="{{ route('admin.product.index') }}">Products</a>
</div>

<div class="navbar-nav">
@auth
<span class="navbar-text">{{ auth()->user()->name }}</span>
<form action="{{ route('logout') }}" method="post">
@csrf
<button type="submit" class="btn btn-link text-light text-decoration-none">Logout</button>
</form>
@endauth
</div>
</div>
</div>
</nav>