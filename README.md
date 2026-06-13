[Русский](#русский) | [English](#english)

---

[![Latest Stable Version](https://img.shields.io/packagist/v/rosgear/rg-wd-tagcloud.svg)](https://packagist.org/packages/rosgear/rg-wd-tagcloud)
[![Total Downloads](https://img.shields.io/packagist/dt/rosgear/rg-wd-tagcloud.svg)](https://packagist.org/packages/rosgear/rg-wd-tagcloud)
[![Author](https://img.shields.io/badge/author-anton.tivonenko@gmail.com-blue.svg)](mailto:anton.tivonenko@gmail)
[![Source Code](https://img.shields.io/badge/source-rosgear/rg--wd--tagcloud-blue.svg)](https://github.com/rosgear/rg-wd-tagcloud)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg)](https://github.com/rosgear/rg-wd-tagcloud/blob/main/LICENSE)
![Component type: widget](https://img.shields.io/badge/component%20type-widget-green.svg)
![Component ID: rg-wd-tagcloud](https://img.shields.io/badge/component%20id-rg.wd.tagcloud-green.svg)
![php 8.2+](https://img.shields.io/badge/php-min%208.2-red.svg)

<a name="русский"></a>
## <img src="https://raw.githubusercontent.com/rosgear/rg-wd-tagcloud/refs/heads/main/assets/images/icon.svg" width="64px" height="64px" align="absmiddle"> Виджет «Облако меток»

Виджет предназначен для визуализации меток (тегов) в формате облака тегов (tag cloud), обеспечивая наглядное представление частотности и значимости тегов.

### Пример применения
### с менеджером виджетов:
```
$cloud = Ge::$app->widgets->get('rg.wd.tagcloud', ['showCounters' => true]);
$cloud->run();
```
#### в шаблоне:
```
echo $this->widget('rg.wd.tagcloud', ['showCounters' => true]);
```
#### с namespace:
```
use Rg\Widget\TagCloud\Widget as Cloud;
echo Cloud::widget(['showCounters' => true]);
```
если namespace ранее не добавлен в PSR, необходимо выполнить:
```
Ge::$loader->addPsr4('Rg\Widget\TagCloud\\', Ge::$app->modulePath . '/rg/rg.wd.tagcloud/src');
```

### Установка

Для добавления виджета в ваш проект, вы можете просто выполнить команду ниже:

```
$ composer require rosgear/rg-wd-tagcloud
```

или добавить в файл composer.json вашего проекта:
```
"require": {
    "rosgear/rg-wd-tagcloud": "*"
}
```
или скачать архив на [странице виджета](https://rosgear.ru/component/rg-wd-tagcloud/) в каталоге приложений RosGear.

После добавления виджета в проект выполните его установку в редакцию веб‑приложения с помощью Панели управления GePanel.

<a name="english"></a>
## <img src="https://raw.githubusercontent.com/rosgear/rg-wd-tagcloud/refs/heads/main/assets/images/icon.svg" width="64px" height="64px" align="absmiddle"> Widget «Tag cloud»

The widget is designed to visualize tags in a tag cloud format, providing a visual representation of the frequency and significance of tags.

### Installation

To add the widget to your project, you can simply run the command below:

```
$ composer require rosgear/rg-wd-tagcloud
```

or add to your project's composer.json file:
```
"require": {
    "rosgear/rg-wd-tagcloud": "*"
}
```
or download the archive from the [widget page](https://rosgear.ru/component/rg-wd-tagcloud/) in the RosGear application catalog.

After adding the widget to the project, install it into the web application edition using the GePanel Control Panel.