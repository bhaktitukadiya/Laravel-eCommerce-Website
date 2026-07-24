@can('product.create')

    <a href="{{ route('products.create') }}"
       class="btn btn-success">

        Add Product

    </a>

@endcan

@can('product.delete')

    <button>

        Delete

    </button>

@endcan
