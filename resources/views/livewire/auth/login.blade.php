<div class="card mb-3">
  <div class="card-body">

    <div class="pt-4 pb-2">
      <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
      <p class="text-center small">Enter your email & password to login</p>
    </div>

    {{-- Flash Message untuk error --}}
    @if (session()->has('error'))
      <div class="alert alert-danger text-center py-2">
        {{ session('error') }}
      </div>
    @endif

    {{-- FORM LOGIN --}}
    <form wire:submit.prevent="login" class="row g-3 needs-validation" novalidate>
      <div class="col-12">
        <label for="yourEmail" class="form-label">Email</label>
        <div class="input-group has-validation">
          <span class="input-group-text" id="inputGroupPrepend">@</span>
          <input 
            type="email" 
            wire:model="email" 
            class="form-control" 
            id="yourEmail" 
            placeholder="you@example.com" 
            required
          >
          <div class="invalid-feedback">Please enter your email.</div>
        </div>
      </div>

      <div class="col-12">
        <label for="yourPassword" class="form-label">Password</label>
        <input 
          type="password" 
          wire:model="password" 
          class="form-control" 
          id="yourPassword" 
          placeholder="••••••••" 
          required
        >
        <div class="invalid-feedback">Please enter your password!</div>
      </div>

      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
      </div>

      <div class="col-12">
        <button class="btn btn-primary w-100" type="submit">
          <span wire:loading.remove>Login</span>
          <span wire:loading>Processing...</span>
        </button>
      </div>

      <div class="col-12">
        <p class="small mb-0 text-center">
          Don't have an account? <a href="#">Create one</a>
        </p>
      </div>
    </form>

  </div>
</div>
