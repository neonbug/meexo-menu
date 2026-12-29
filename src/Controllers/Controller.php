<?php namespace Neonbug\Menu\Controllers;

use App;
use Cache;
use Neonbug\Common\Helpers\ItemCache;

class Controller extends \App\Http\Controllers\Controller {
	
	const PACKAGE_NAME  = 'menu';
	const PREFIX        = 'menu';
	const CONFIG_PREFIX = 'neonbug.menu';
	
	private $model;
	
	public function __construct()
	{
		$this->model = config(static::CONFIG_PREFIX . '.model');
	}
	
	public function index()
	{
		$get_items = function() {
			$repo = App::make('\Neonbug\Menu\Repositories\MenuRepository');
			$items = $repo->getStructuredItems();
			$items = $items['items'];
			
			return $items;
		};
		
		$items = (!App::environment('production') ? $get_items() : 
			Cache::rememberForever(ItemCache::itemsKey(static::PACKAGE_NAME), $get_items));
		
		return App::make('\Neonbug\Common\Helpers\CommonHelper')
			->loadView(static::PACKAGE_NAME, 'index', [ 'items' => $items ]);
	}
	
}
