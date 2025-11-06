<div>
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Hotels</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item">Pages</li>
          <li class="breadcrumb-item active">Hotels</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              
              <!-- Header Title, Search & Create Button -->
              <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
                <h5 class="card-title mb-0">Hotel List</h5>

                <div class="d-flex align-items-center gap-2">
                  <input 
                    type="text" 
                    wire:model.live.debounce.500ms="search" 
                    class="form-control"
                    style="width: 250px"
                    placeholder="Search hotel name or address...">
                  
                  <a href="/hotels/create" class="btn btn-primary btn-sm" wire:navigate>
                    + Create Hotel
                  </a>
                </div>
              </div>

              <!-- Success Message -->
              @if (session()->has('message'))
                <div class="alert alert-success">
                  {{ session('message') }}
                </div>
              @endif

              <!-- Table -->
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Address</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Check In Time</th>
                    <th scope="col">Check Out Time</th>
                    <th scope="col" class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($hotels as $index => $hotel)
                  <tr>
                    <th scope="row">{{ $hotels->firstItem() + $index }}</th>
                    <td>{{ $hotel->name }}</td>
                    <td>{{ $hotel->address }}</td>
                    <td>{{ $hotel->phone }}</td>
                    <td>{{ $hotel->email }}</td>
                    <td>{{ $hotel->check_in_time }}</td>
                    <td>{{ $hotel->check_out_time }}</td>
                    <td class="text-center">
                      <a href="/hotels/{{ $hotel->id }}/edit" 
                         class="btn btn-warning btn-sm" wire:navigate>
                        Edit
                      </a>
                      <button 
                        type="button" 
                        class="btn btn-danger btn-sm"
                        wire:click="delete({{ $hotel->id }})"
                        onclick="return confirm('Are you sure you want to delete this hotel?')">
                        Delete
                      </button>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="8" class="text-center text-muted py-3">
                      No hotels found.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>

              <!-- Pagination -->
              <div class="d-flex justify-content-center mt-3">
                {{ $hotels->links() }}
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->
</div>
