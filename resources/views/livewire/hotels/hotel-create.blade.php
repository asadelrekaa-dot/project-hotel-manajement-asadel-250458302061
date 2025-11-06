<div>
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Create Hotel</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('hotels.list') }}">Home</a></li>
          <li class="breadcrumb-item">Hotels</li>
          <li class="breadcrumb-item active">Create</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">

              <h5 class="card-title">Add New Hotel</h5>

              <form wire:submit.prevent="create">
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Hotel Name</label>
                  <div class="col-sm-10">
                    <input type="text" wire:model="name" class="form-control" placeholder="Enter hotel name">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Address</label>
                  <div class="col-sm-10">
                    <textarea class="form-control" wire:model="address" placeholder="Enter hotel address"></textarea>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Phone</label>
                  <div class="col-sm-10">
                    <input type="text" wire:model="phone" class="form-control" placeholder="Enter phone number">
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" wire:model="email" class="form-control" placeholder="Enter email address">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Stars</label>
                  <div class="col-sm-10">
                    <input type="number" wire:model="stars" class="form-control" min="1" max="5" placeholder="1-5">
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
                  <button type="submit" class="btn btn-primary">Create Hotel</button>
                  <a href="{{ route('hotels.list') }}" class="btn btn-secondary">Cancel</a>
                </div>
              </form>

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->
</div>
