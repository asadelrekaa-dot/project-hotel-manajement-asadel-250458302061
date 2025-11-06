<div>
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Edit Hotel</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('hotels.list') }}">Home</a></li>
          <li class="breadcrumb-item">Hotels</li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Update Hotel Information</h5>

              <form wire:submit.prevent="update">
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Hotel Name</label>
                  <div class="col-sm-10">
                    <input type="text" wire:model="name" class="form-control">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Address</label>
                  <div class="col-sm-10">
                    <textarea wire:model="address" class="form-control"></textarea>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Phone</label>
                  <div class="col-sm-10">
                    <input type="text" wire:model="phone" class="form-control">
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" wire:model="email" class="form-control">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Stars</label>
                  <div class="col-sm-10">
                    <input type="number" wire:model="stars" class="form-control" min="1" max="5">
                    @error('stars') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Check In Time</label>
                  <div class="col-sm-10">
                    <input type="datetime-local" wire:model="check_in_time" class="form-control">
                    @error('check_in_time') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Check Out Time</label>
                  <div class="col-sm-10">
                    <input type="datetime-local" wire:model="check_out_time" class="form-control">
                    @error('check_out_time') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="text-end">
                  <button type="submit" class="btn btn-primary">Update</button>
                  <a href="{{ route('hotels.list') }}" class="btn btn-secondary">Cancel</a>
                </div>
              </form>

            </div>
          </div>

        </div>
      </div>
    </section>
  </main>
</div>
