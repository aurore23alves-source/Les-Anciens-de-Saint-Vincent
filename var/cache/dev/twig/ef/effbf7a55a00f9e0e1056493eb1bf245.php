<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @UXToolkit/doc/_installation.md.twig */
class __TwigTemplate_e1cdd522e1fa1d576f9923bae74bf8bd extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@UXToolkit/doc/_installation.md.twig"));

        // line 1
        if (((isset($context["format"]) || array_key_exists("format", $context) ? $context["format"] : (function () { throw new RuntimeError('Variable "format" does not exist.', 1, $this->source); })()) == "markdown")) {
            // line 2
            if ( !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 2, $this->source); })()), "manifest", [], "any", false, false, false, 2), "versionAdded", [], "any", false, false, false, 2))) {
                // line 3
                yield "> [!NOTE]
> Available since UX Toolkit ";
                // line 4
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 4, $this->source); })()), "manifest", [], "any", false, false, false, 4), "versionAdded", [], "any", false, false, false, 4), "html", null, true);
                yield ".

";
            }
            // line 7
            yield "```shell
php bin/console ux:install ";
            // line 8
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 8, $this->source); })()), "name", [], "any", false, false, false, 8), "html", null, true);
            yield " --kit ";
            yield (string) $this->escaper->escape((isset($context["kit_id"]) || array_key_exists("kit_id", $context) ? $context["kit_id"] : (function () { throw new RuntimeError('Variable "kit_id" does not exist.', 8, $this->source); })()), "html", null, true);
            yield "
```
";
        } else {
            // line 11
            yield "::: tabs

:: tab Automatic

";
            // line 15
            if ( !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 15, $this->source); })()), "manifest", [], "any", false, false, false, 15), "versionAdded", [], "any", false, false, false, 15))) {
                // line 16
                yield "> [!NOTE]
> Available since UX Toolkit ";
                // line 17
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 17, $this->source); })()), "manifest", [], "any", false, false, false, 17), "versionAdded", [], "any", false, false, false, 17), "html", null, true);
                yield ".

";
            }
            // line 20
            yield "```shell
php bin/console ux:install ";
            // line 21
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["recipe"]) || array_key_exists("recipe", $context) ? $context["recipe"] : (function () { throw new RuntimeError('Variable "recipe" does not exist.', 21, $this->source); })()), "name", [], "any", false, false, false, 21), "html", null, true);
            yield " --kit ";
            yield (string) $this->escaper->escape((isset($context["kit_id"]) || array_key_exists("kit_id", $context) ? $context["kit_id"] : (function () { throw new RuntimeError('Variable "kit_id" does not exist.', 21, $this->source); })()), "html", null, true);
            yield "
```

:: tab Manual
";
            // line 25
            if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["php_package_dependencies"]) || array_key_exists("php_package_dependencies", $context) ? $context["php_package_dependencies"] : (function () { throw new RuntimeError('Variable "php_package_dependencies" does not exist.', 25, $this->source); })()))) {
                // line 26
                yield "Install the following Composer dependencies:

```shell
composer require ";
                // line 29
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join((isset($context["php_package_dependencies"]) || array_key_exists("php_package_dependencies", $context) ? $context["php_package_dependencies"] : (function () { throw new RuntimeError('Variable "php_package_dependencies" does not exist.', 29, $this->source); })()), " "), "html", null, true);
                yield "
```
";
            }
            // line 32
            if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["npm_package_dependencies"]) || array_key_exists("npm_package_dependencies", $context) ? $context["npm_package_dependencies"] : (function () { throw new RuntimeError('Variable "npm_package_dependencies" does not exist.', 32, $this->source); })()))) {
                // line 33
                yield "Install the following front-end dependencies:

```shell
npm install ";
                // line 36
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join((isset($context["npm_package_dependencies"]) || array_key_exists("npm_package_dependencies", $context) ? $context["npm_package_dependencies"] : (function () { throw new RuntimeError('Variable "npm_package_dependencies" does not exist.', 36, $this->source); })()), " "), "html", null, true);
                yield "
# ...or with Symfony AssetMapper
php bin/console importmap:require ";
                // line 38
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::join((isset($context["importmap_package_dependencies"]) || array_key_exists("importmap_package_dependencies", $context) ? $context["importmap_package_dependencies"] : (function () { throw new RuntimeError('Variable "importmap_package_dependencies" does not exist.', 38, $this->source); })()), " "), "html", null, true);
                yield "
```
";
            }
            // line 41
            yield "Copy the following file(s) into your app:
";
            // line 42
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["files"]) || array_key_exists("files", $context) ? $context["files"] : (function () { throw new RuntimeError('Variable "files" does not exist.', 42, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["file"]) {
                // line 43
                yield "```";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["file"], "language", [], "any", false, false, false, 43), "html", null, true);
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["file"], "info", [], "any", false, false, false, 43)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . CoreExtension::getAttribute($this->env, $this->source, $context["file"], "info", [], "any", false, false, false, 43))) : (""));
                yield "
";
                // line 44
                yield (string) Twig\Extension\CoreExtension::trim(CoreExtension::getAttribute($this->env, $this->source, $context["file"], "content", [], "any", false, false, false, 44));
                yield "
```
";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['file'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 47
            yield ":::
";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@UXToolkit/doc/_installation.md.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  157 => 47,  147 => 44,  141 => 43,  137 => 42,  134 => 41,  128 => 38,  123 => 36,  118 => 33,  116 => 32,  110 => 29,  105 => 26,  103 => 25,  94 => 21,  91 => 20,  85 => 17,  82 => 16,  80 => 15,  74 => 11,  66 => 8,  63 => 7,  57 => 4,  54 => 3,  52 => 2,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if format == \x27markdown\x27 %}
{% if recipe.manifest.versionAdded is not null %}
> [!NOTE]
> Available since UX Toolkit {{ recipe.manifest.versionAdded }}.

{% endif %}
```shell
php bin/console ux:install {{ recipe.name }} --kit {{ kit_id }}
```
{% else %}
::: tabs

:: tab Automatic

{% if recipe.manifest.versionAdded is not null %}
> [!NOTE]
> Available since UX Toolkit {{ recipe.manifest.versionAdded }}.

{% endif %}
```shell
php bin/console ux:install {{ recipe.name }} --kit {{ kit_id }}
```

:: tab Manual
{% if php_package_dependencies is not empty %}
Install the following Composer dependencies:

```shell
composer require {{ php_package_dependencies|join(\x27 \x27) }}
```
{% endif %}
{% if npm_package_dependencies is not empty %}
Install the following front-end dependencies:

```shell
npm install {{ npm_package_dependencies|join(\x27 \x27) }}
# ...or with Symfony AssetMapper
php bin/console importmap:require {{ importmap_package_dependencies|join(\x27 \x27) }}
```
{% endif %}
Copy the following file(s) into your app:
{% for file in files %}
```{{ file.language }}{{ (file.info ? \x27 \x27 ~ file.info : \x27\x27)|raw }}
{{ file.content|trim|raw }}
```
{% endfor %}
:::
{% endif %}
", "@UXToolkit/doc/_installation.md.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\ux-toolkit\\templates\\doc\\_installation.md.twig");
    }
}
