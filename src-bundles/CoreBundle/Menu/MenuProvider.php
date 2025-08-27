<?php

namespace CoreBundle\Menu;

use Knp\Menu\FactoryInterface;
use Knp\Menu\ItemInterface;
use Knp\Menu\Provider\MenuProviderInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class MenuProvider implements MenuProviderInterface
{
    protected $factory;
    protected $menus;
    protected $securityToken;
    protected $securityAutorization;

    public function __construct(FactoryInterface $factory, TokenStorageInterface $securityToken, AuthorizationCheckerInterface $securityAutorization, $menus = array())
    {
        $this->factory = $factory;
        $this->menus = $menus;
        $this->securityToken = $securityToken;
        $this->securityAutorization = $securityAutorization;
    }

    public function get(string $name, array $options = array()): ItemInterface
    {
        if ('top' == $name) {
            return $this->getTopMenu();
        }

        return $this->getLeftMenu();
    }

    protected function getLeftMenu()
    {
        $menu = $this->factory->createItem('root');
        $menu->setChildrenAttribute('class', 'nav navbar-scroll');
        $menu->setChildrenAttribute('id', 'side-menu');
        $items = $this->menus['main']['items'];
        uasort($items, function ($a, $b) {
            if ($a['orden'] == $b['orden']) {
                return 0;
            }

            return $a['orden'] < $b['orden'] ? -1 : 1;
        });
        $this->addItems($menu, $items);

        return $menu;
    }

    protected function getTopMenu()
    {
        $menu = $this->factory->createItem('root');
        $menu->setChildrenAttribute('class', 'nav navbar-top-links navbar-left');
        $sistemas = $this->securityToken->getToken()->getUser()->getAplicacionesAccesibles();
        foreach ($sistemas as $sistema) {
            if ($sistema['menu']) {
                $item = array('uri' => $sistema['url'], 'icon' => $sistema['icono']);
                $menuItem = $this->addMenuItem($menu, $sistema['nombre'], $item);
                $menuItem->setLinkAttribute('target', '_blank');
            }
        }

        return $menu;
    }

    protected function addItems($menu, $items)
    {
        foreach ($items as $label => $item) {
            if ($this->isGrantedMenu($item)) {
                $sm = $this->addMenuItem($menu, $label, $item);
                if (!empty($item['children'])) {
                    $this->addItems($sm, $item['children']);
                }
            }
        }
    }

    protected function addMenuItem($menu, $label, $item)
    {
        $sm = $menu->addChild($label, $item);
        $sm->setExtra('safe_label', true);

        if (!empty($item['ajax'])) {
            $sm->setLinkAttribute('data-pjax', '');
        }

        if (isset($item['link'])) {
            foreach ($item['link'] as $atributo => $valor) {
                $sm->setLinkAttribute($atributo, $valor);
            }
        }

        if (! empty($item['target'])) {
            $sm->setLinkAttribute('target', $item['target']);
        }
        
        if (!empty($item['icon'])) {
            $label = "<i class='{$item['icon']}'></i> <span class='nav-label'>$label</span>";
        }

        if (!empty($item['children'])) {
            //$sm->setAttribute('class', 'navbar-scroll');      //Scroll por seccion? se ve raro
            $label .= '<span class="fa arrow"></span>';
            $sm->setChildrenAttribute('class', 'nav');
        }

        $sm->setLabel($label);

        return $sm;
    }

    protected function isGrantedMenu($item)
    {
        if (!$item['roles']) {
            return true;
        }

        // fixme: esto soporta un solo rol en menú!!!

        return $this->securityAutorization->isGranted(current($item['roles']));
    }

    public function has(string $name, array $options = []): bool
    {
        return isset($this->menus[$name]) || $name == 'top';
    }
}
