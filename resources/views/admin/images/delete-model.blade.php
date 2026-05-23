<form action="{{route('conversion.images.remove')}}" method="post">
      @csrf
      <input name="id" type="hidden" value="{{$image->id}}">
      <div class="modal fade" id="removeModel'{{$image->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Remove Image</h5>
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
      </div>
  </form>
