<div class="modal fade" id="removeModel{{ $user->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

<form action="{{ route('admin.users.delete') }}" method="post">
           @csrf
            <input name="id" type="hidden" value="{{ $user->id }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Remove {{ $user->first_name }} </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                <h1 class="text-danger">Are you sure?</h1>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Remove</button>
                                </div>
                            </div>
                        </div>
                </form>
  </div>
