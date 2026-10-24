<?php

namespace App\Sidebar;

use Maatwebsite\Sidebar\Menu;
use Maatwebsite\Sidebar\Sidebar;
use App\Support\Modules;

class AdminSidebar implements Sidebar
{
    /**
     * The menu instance.
     *
     * @var \Maatwebsite\Sidebar\Menu
     */
    protected $menu;

    /**
     * Create a new sidebar instance.
     *
     * @param \Maatwebsite\Sidebar\Menu $menu
     * @return void
     */
    public function __construct(Menu $menu)
    {
        $this->menu = $menu;
    }

    /**
     * Get the built menu.
     *
     * @return \Maatwebsite\Sidebar\Menu
     */
    public function getMenu()
    {
        $this->build();

        return $this->menu;
    }

    /**
     * Build the sidebar menu.
     *
     * @return void
     */
    public function build()
    {
        foreach (Modules::SIDEBAR_EXTENDERS as $extender) {
            $this->add($extender);
        }
    }



    /**
     * Add sidebar extender to the menu.
     *
     * @param string $extender
     * @return void
     */
    private function add($extender)
    {
        if (class_exists($extender)) {
            resolve($extender)->extend($this->menu);
        }

        $this->menu->add($this->menu);
    }
}
