<?php

namespace Modules\Admin\Traits;

use Illuminate\Http\Request;
use Modules\Support\Search\Searchable;
use Modules\Admin\Ui\Facades\TabManager;
use Excel;

trait HasCrudActions {

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        if ($request->has('query')) {
            return $this->getModel()
                            ->search($request->get('query'))
                            ->query()
                            ->limit($request->get('limit', 10))
                            ->get();
        }

        if ($request->has('table')) {
            return $this->getModel()->table($request);
        }

        return view("{$this->viewPath}.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $data = array_merge([
            'tabs' => TabManager::get($this->getModel()->getTable()),
            $this->getResourceName() => $this->getModel(),
                ], $this->getFormData('create'));

        return view("{$this->viewPath}.create", $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store() {
        $this->disableSearchSyncing();

        $entity = $this->getModel()->create(
                $this->getRequest('store')->all()
        );

        $inputs = $this->getRequest('store')->all();

        if (isset($inputs['productbrandsprices']) && isset($inputs['productbrands'])) {
            \Modules\Brand\Entities\BrandPrice::where('prod_id', $entity['id'])->delete();
            $tt = 0;
            foreach ($inputs['productbrandsprices'] as $productbrandsprices) {
                $prdprice = new \Modules\Brand\Entities\BrandPrice();
                $prdprice->prod_id = $entity['id'];
                $prdprice->brand_id = $inputs['productbrands'][$tt];
                $prdprice->price = $productbrandsprices;
                $prdprice->save();
                $tt++;
            }
        }
        if (isset($inputs['special_price'])) {
            $entity->selling_price = $inputs['special_price'];
            $entity->save();
        }
        if (isset($inputs['brands_users_upload'])) {

            if (isset($inputs['user_name']) && $inputs['user_nums']) {
                $usess = new \Modules\Brand\Entities\BrandUser();
                $usess->brand_id = $entity['id'];
                $usess->locale = '';
                $usess->status = '1';
                $usess->name = $inputs['user_name'];
                $usess->nums = $inputs['user_nums'];
                $usess->collegue = $inputs['user_collegue'];
                $usess->spec = $inputs['user_spec'];
                $usess->sex = $inputs['user_sex'];
                $usess->nation = $inputs['user_nation'];
                $usess->save();
            }
            if (isset($inputs['filemr']) && $inputs['filemr']) {
                $import = new \FleetCart\Imports\BrandUserImport();

                Excel::import($import, $inputs['filemr']);

                foreach ($import->rows as $rs) {
                    $usess = new \Modules\Brand\Entities\BrandUser();
                    $usess->brand_id = $entity['id'];
                    $usess->locale = '';
                    $usess->status = '1';
                    $usess->name = $rs[0];
                    $usess->nums = $rs[1];
                    $usess->collegue = $rs[2];
                    $usess->spec = $rs[3];
                    $usess->sex = $rs[4];
                    $usess->nation = $rs[5];
                    $usess->save();
                }
            }
        }
        $this->searchable($entity);

        if (method_exists($this, 'redirectTo')) {
            return $this->redirectTo($entity);
        }

        return redirect()->route("{$this->getRoutePrefix()}.index")
                        ->withSuccess(trans('admin::messages.resource_saved', ['resource' => $this->getLabel()]));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        $entity = $this->getEntity($id);

        if (request()->wantsJson()) {
            return $entity;
        }

        return view("{$this->viewPath}.show")->with($this->getResourceName(), $entity);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
        $data = array_merge([
            'tabs' => TabManager::get($this->getModel()->getTable()),
            $this->getResourceName() => $this->getEntity($id),
                ], $this->getFormData('edit', $id));

        return view("{$this->viewPath}.edit", $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update($id) {
        $entity = $this->getEntity($id);

        $this->disableSearchSyncing();

        $inputs = $this->getRequest('update')->all();

        if (isset($inputs['products']) && isset($inputs['colors'])) {
//            \Modules\Product\Entities\ProductColor::where('product_id', $id)->delete();
            $colors = $inputs['colors'];
            \Modules\Product\Entities\ProductColor::where('product_id', $id)->delete();
            $ii = 0;
            foreach ($inputs['products'] as $products) {

                if ($products) {
                    $first = \Modules\Product\Entities\Product::where('id', $products)->first();
                    $prod = new \Modules\Product\Entities\ProductColor();
                    $prod->product_id = $id;
                    $prod->color = $colors[$ii];
                    $prod->other = $products;
                    $prod->product_url = 'products/' . $first['slug'];
                    $prod->save();
                    $ii++;
//                    foreach ($inputs['products'] as $prods) {
//                        if ($products && $prods) {
//                              
//                            $first = \Modules\Product\Entities\Product::where('id', $prods)->first();
//                            $prod = \Modules\Product\Entities\ProductColor::where('product_id', $products)->where('other', $prods)->first();
//
//                            if (!$prod)
//                                $prod = new \Modules\Product\Entities\ProductColor();
//
//                            $prod->product_id = $products;
//                            $prod->color = $colors[$ii];
//                            $prod->other = $prods;
//                            $prod->product_url = 'products/' . $first['slug'];
//
//                            $prod->save();
//                            
//                        }
//                        
//                    }
                }
            }
        }
        if (isset($inputs['productbrandsprices']) && isset($inputs['productbrands'])) {
            \Modules\Brand\Entities\BrandPrice::where('prod_id', $entity['id'])->delete();
            $tt = 0;
            foreach ($inputs['productbrandsprices'] as $productbrandsprices) {
                $prdprice = new \Modules\Brand\Entities\BrandPrice();
                $prdprice->prod_id = $entity['id'];
                $prdprice->brand_id = $inputs['productbrands'][$tt];
                $prdprice->price = $productbrandsprices;
                $prdprice->save();
                $tt++;
            }
        }
        if (isset($inputs['brands_users_upload'])) {
            if (isset($inputs['user_name']) && $inputs['user_nums']) {
                $usess = new \Modules\Brand\Entities\BrandUser();
                $usess->brand_id = $entity['id'];
                $usess->locale = '';
                $usess->status = '1';
                $usess->name = $inputs['user_name'];
                $usess->nums = $inputs['user_nums'];
                $usess->collegue = $inputs['user_collegue'];
                $usess->spec = $inputs['user_spec'];
                $usess->sex = $inputs['user_sex'];
                $usess->nation = $inputs['user_nation'];
                $usess->save();
            }
            if (isset($inputs['filemr']) && $inputs['filemr']) {
                $import = new \FleetCart\Imports\BrandUserImport();

                Excel::import($import, $inputs['filemr']);

                foreach ($import->rows as $rs) {
                    $usess = new \Modules\Brand\Entities\BrandUser();
                    $usess->brand_id = $id;
                    $usess->locale = '';
                    $usess->status = '1';
                    $usess->name = $rs[0];
                    $usess->nums = $rs[1];
                    $usess->collegue = $rs[2];
                    $usess->spec = $rs[3];
                    $usess->sex = $rs[4];
                    $usess->nation = $rs[5];
                    $usess->save();
                }
            }
        }
        $entity->update($inputs);
        if (isset($inputs['special_price'])) {
            $entity->selling_price = $inputs['special_price'];
            $entity->save();
        }
        $this->searchable($entity);

        if (method_exists($this, 'redirectTo')) {
            return $this->redirectTo($entity)
                            ->withSuccess(trans('admin::messages.resource_saved', ['resource' => $this->getLabel()]));
        }

        return redirect()->route("{$this->getRoutePrefix()}.index")
                        ->withSuccess(trans('admin::messages.resource_saved', ['resource' => $this->getLabel()]));
    }

    /**
     * Destroy resources by given ids.
     *
     * @param string $ids
     * @return void
     */
    public function destroy($ids) {
        $this->getModel()
                ->withoutGlobalScope('active')
                ->whereIn('id', explode(',', $ids))
                ->delete();
    }

    /**
     * Get an entity by the given id.
     *
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Model
     */
    protected function getEntity($id) {
        return $this->getModel()
                        ->with($this->relations())
                        ->withoutGlobalScope('active')
                        ->findOrFail($id);
    }

    /**
     * Get the relations that should be eager loaded.
     *
     * @return array
     */
    private function relations() {
        return collect($this->with ?? [])->mapWithKeys(function ($relation) {
                    return [$relation => function ($query) {
                    return $query->withoutGlobalScope('active');
                }];
                })->all();
    }

    /**
     * Get form data for the given action.
     *
     * @param string $action
     * @param mixed ...$args
     * @return array
     */
    protected function getFormData($action, ...$args) {
        if (method_exists($this, 'formData')) {
            return $this->formData(...$args);
        }

        if ($action === 'create' && method_exists($this, 'createFormData')) {
            return $this->createFormData();
        }

        if ($action === 'edit' && method_exists($this, 'editFormData')) {
            return $this->editFormData(...$args);
        }

        return [];
    }

    /**
     * Get name of the resource.
     *
     * @return string
     */
    protected function getResourceName() {
        if (isset($this->resourceName)) {
            return $this->resourceName;
        }

        return lcfirst(class_basename($this->model));
    }

    /**
     * Get label of the resource.
     *
     * @return void
     */
    protected function getLabel() {
        return trans($this->label);
    }

    /**
     * Get route prefix of the resource.
     *
     * @return string
     */
    protected function getRoutePrefix() {
        if (isset($this->routePrefix)) {
            return $this->routePrefix;
        }

        return "admin.{$this->getModel()->getTable()}";
    }

    /**
     * Get a new instance of the model.
     *
     * @return void
     */
    protected function getModel() {
        return new $this->model;
    }

    /**
     * Get request object
     *
     * @param string $action
     * @return \Illuminate\Http\Request
     */
    protected function getRequest($action) {
        if (!isset($this->validation)) {
            return request();
        }

        if (isset($this->validation[$action])) {
            return resolve($this->validation[$action]);
        }

        return resolve($this->validation);
    }

    /**
     * Disable search syncing for the entity.
     *
     * @return void
     */
    protected function disableSearchSyncing() {
        if ($this->isSearchable()) {
            $this->getModel()->disableSearchSyncing();
        }
    }

    /**
     * Determine if the entity is searchable.
     *
     * @return bool
     */
    protected function isSearchable() {
        return in_array(Searchable::class, class_uses_recursive($this->getModel()));
    }

    /**
     * Make the given model instance searchable.
     *
     * @return void
     */
    protected function searchable($entity) {
        if ($this->isSearchable($entity)) {
            $entity->searchable();
        }
    }
}
