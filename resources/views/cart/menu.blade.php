<!-- ORDER MODAL (must be OUTSIDE the loop!) -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row">

          <!-- LEFT IMAGE -->
          <div class="col-md-4 text-center">
            <img id="modalImage" src="" class="img-fluid rounded">
          </div>

          <!-- RIGHT SIDE DETAILS -->
          <div class="col-md-8">
            <h4 id="modalName"></h4>
            <p id="modalDescription"></p>
            <h5 class="text-danger">₱ <span id="modalPrice"></span></h5>

            <div class="mt-3 text-end">
              <button class="btn btn-success" id="buyNowBtn">Buy Now</button>
              <button class="btn btn-warning" id="addCartBtn">Add to Cart</button>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
