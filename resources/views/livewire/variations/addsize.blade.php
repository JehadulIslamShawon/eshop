<div>
     <div class="row">
        <div class="col-lg-6">
           <div class="card">
            <div class="card-header">add size</div>
            <div class="card-body">
                @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
             @endif
                 <form wire:submit.prevent="size_insert">
                    {{-- <input type="text" wire:model.live ='shawon'> --}}
                    {{-- <p style="color:red">write:{{ $shawon }}</p> --}}

                <div class="form-group">
                    <label>Add Product Size Variation</label>
                    <input type="size" class="form-control" wire:model="size">
                </div>

                <button type="submit" class="btn btn-primary">Add Size</button>
            </form>
            </div>
           </div>
        </div>
        <div class="col-lg-5">
           <div class="card">
            <div class="card-header">Size Variation</div>
            <div class="card-body">
                 <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">Serial</th>
                        <th scope="col">Size</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                @foreach ($sizes as $size)
                    <tbody>
                    <tr>
                        <th scope="row">{{$loop->iteration}}</th>
                        <td>{{$size->size}}</td>
                        <td><button class="btn btn-danger btn-sm" wire:click="delete_size({{$size->id}})">Delete</button></td>
                    </tr>
                </tbody>
                @endforeach
            </table>
            </div>
           </div>
        </div>
    </div>
</div>
