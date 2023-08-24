<?php

/**
 * Класс для работы с CRM
 *
 * Class CUtilCRM
 */
class CUtilCRM
{
    /**
     * Код компонента, вызываемого по умолчанию в CRM
     */
     const DEFAULT_COMPONENT = 'orders';

    /**
     * Список копонентов CRM
     * @var array
     */
    private static $components = array(
        'addPlace'  => 'place.add',
        'orders'    => 'orders.list',
        'place'     => 'place',
        'promotion' => 'promotion',
        'analytic'  => 'analytic',
        'support'   => 'support',
        'history'   => 'history',
        'settings'  => 'settings',
        'change'    => 'system.auth.changepasswd',
    );

    /**
     * Возвращает шаблон компонента
     * @param $componentCode
     * @return string
     */
    public static function getTemplate($componentCode)
    {
        if ($componentCode == 'orders') {
            # Нам нужно по-разному выводить заказы - в зависимости от прав, и устройства
            # Полноценный адаптив пока не завезли, соответственно пока обходимся так
            $template = CEnvironment::isMobile() ? 'mobile' : 'desktop';
        } else {
            $template = '.default';
        }

        return $template;
    }

    /**
     * Проверяет наличие компонента в списке $components
     *
     * @param $componentCode
     * @return bool
     */
    public static function isComponentValid($componentCode)
    {
        return self::$components[$componentCode] !== NULL;
    }

    public static function getCurrentComponent($request)
    {
        return self::$components[$request];
    }

    /**
     * Возвращает список компонентов CRM
     * @return array
     */
    public static function getComponentsList()
    {
        return self::$components;
    }

    /**
     * Возвращает код компонента, вызываемого по умолчанию
     * @return string
     */
    public static function getDefaultComponent()
    {
        return self::DEFAULT_COMPONENT;
    }
}
