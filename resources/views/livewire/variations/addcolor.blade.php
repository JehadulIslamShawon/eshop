<div>
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">Add Color</div>
                <div class="card-body">
                    @if (session('success_color'))
                        <div class="alert alert-success">
                            {{ session('success_color') }}
                        </div>
                    @endif
                    <form wire:submit.prevent="color_insert">

                        <div class="form-group">
                            <label>Add Color Name</label>
                            <input type="text" class="form-control" wire:model="color" required>
                            <div>
                                @error('color')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Add Color Code</label>
                            <input type="color" class="form-control" wire:model="color_code">
                             @error('color_code')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Add Color</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Color Variation</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">Serial</th>
                                <th scope="col">Color Name</th>
                                <th scope="col">Color</th>
                                <th scope="col">Color Code</th>
                                <th colspan="2" scope="col">Actions</th>
                            </tr>
                        </thead>
                        @foreach ($colors as $color)
                            <tbody>
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ ucwords($color->color) }}</td>
                                    <td>
                                        <span
                                            style="background-color:{{ $color->color_code }}; color:{{ $color->color_code }}; ">Shawon</span>
                                    </td>
                                    <td>{{ $color->color_code }}</td>

                                    <td>
                                        <button class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#edit_color{{ $color->id }}"
                                            wire:click="edit_color({{ $color->id }})">Edit</button>

                                        <!-- Button trigger modal -->
                                        <!-- Modal -->
                                        <div wire:ignore.self class="modal fade" id="edit_color{{ $color->id }}"
                                            tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Update Color</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="col-lg-12">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <form
                                                                        wire:submit.prevent="color_update({{ $color->id }})">
                                                                        <div class="form-group">
                                                                            <label>Update Color Name</label>
                                                                            <input type="text" class="form-control"
                                                                                wire:model="ucolor">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label>Update Color Code</label>
                                                                            <input type="color" class="form-control"
                                                                                wire:model="ucolor_code">
                                                                        </div>
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-dismiss="modal">Close</button>
                                                                        <button class="btn btn-primary">Update
                                                                            Color</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><button class="btn btn-danger btn-sm" wire:click="delete_color({{$color->id}})">Delete</button></td>

                                </tr>
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
