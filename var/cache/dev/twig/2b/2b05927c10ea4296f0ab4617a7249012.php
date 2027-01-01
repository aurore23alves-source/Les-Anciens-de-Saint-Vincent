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

/* components/Select/Item.html.twig */
class __TwigTemplate_6f4fc13ff04081981cff919d36d03317 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Select/Item.html.twig"));

        // line 1
        $propsNames = ['value', 'disabled'];
        $context['attributes'] = $context['attributes']->without(...$propsNames);
        if (array_key_exists('value', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "value" in template "components/Select/Item.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('value', $context)) {        
            throw new \Twig\Error\RuntimeError('Prop "value" should be defined.');            
        }        
        if (array_key_exists('disabled', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "disabled" in template "components/Select/Item.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('disabled', $context)) {            $context['disabled'] = false;
        }        
        if (array_key_exists('disabled', $context['__context'] ?? [])) {
            $context['disabled'] = false;
        }
        foreach ($context['attributes']->all() as $key => $value) {
unset($context[$key]);
        }
        // line 7
        $context["_select_value"] = $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->inject("select.value", "");
        // line 8
        $context["_selected"] = ((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 8, $this->source); })()) === (isset($context["_select_value"]) || array_key_exists("_select_value", $context) ? $context["_select_value"] : (function () { throw new RuntimeError('Variable "_select_value" does not exist.', 8, $this->source); })()));
        // line 9
        yield "<div
    role=\"option\"
    tabindex=\"-1\"
    data-slot=\"select-item\"
    data-select-target=\"item\"
    data-value=\"";
        // line 14
        yield (string) $this->escaper->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 14, $this->source); })()), "html", null, true);
        yield "\"
    data-disabled=\"";
        // line 15
        yield (string) (((($tmp = (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 15, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
        yield "\"
    aria-selected=\"";
        // line 16
        yield (string) (((($tmp = (isset($context["_selected"]) || array_key_exists("_selected", $context) ? $context["_selected"] : (function () { throw new RuntimeError('Variable "_selected" does not exist.', 16, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
        yield "\"
    aria-disabled=\"";
        // line 17
        yield (string) (((($tmp = (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 17, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
        yield "\"
    ";
        // line 18
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 18, $this->source); })()), "defaults", [["class" => $this->env->getRuntime('TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime')->classes("group/select-item relative flex w-full cursor-default items-center gap-1.5 rounded-md py-1 pe-8 ps-1.5 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground focus:**:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=size-])]:size-4"), "data-action" => "click->select#selectItem pointermove->select#highlightItem pointerleave->select#unhighlightItem"]], "method", false, false, false, 18), "html", null, true);
        // line 21
        yield "
>
    <span data-slot=\"select-item-indicator\" class=\"pointer-events-none absolute end-2 flex size-4 items-center justify-center opacity-0 group-aria-selected/select-item:opacity-100\">
        ";
        // line 24
        yield (string) $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->render("ux:icon", ["name" => "lucide:check", "class" => "size-4"]);
        yield "
    </span>
    <span data-slot=\"select-item-text\" class=\"flex flex-1 gap-2\">";
        // line 28
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 29
        yield "</span>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/Select/Item.html.twig";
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
        return array (  124 => 28,  114 => 29,  112 => 28,  107 => 24,  102 => 21,  100 => 18,  96 => 17,  92 => 16,  88 => 15,  84 => 14,  77 => 9,  75 => 8,  73 => 7,  51 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## string The value submitted when this item is selected.
    value,
    ## boolean Whether the item is disabled.
    disabled = false
-%}
{%- set _select_value = inject(\x27select.value\x27, \x27\x27) -%}
{%- set _selected = value is same as(_select_value) -%}
<div
    role=\"option\"
    tabindex=\"-1\"
    data-slot=\"select-item\"
    data-select-target=\"item\"
    data-value=\"{{ value }}\"
    data-disabled=\"{{ disabled ? \x27true\x27 : \x27false\x27 }}\"
    aria-selected=\"{{ _selected ? \x27true\x27 : \x27false\x27 }}\"
    aria-disabled=\"{{ disabled ? \x27true\x27 : \x27false\x27 }}\"
    {{ attributes.defaults({
        class: \x27group/select-item relative flex w-full cursor-default items-center gap-1.5 rounded-md py-1 pe-8 ps-1.5 text-sm outline-hidden select-none focus:bg-accent focus:text-accent-foreground focus:**:text-accent-foreground data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*=size-])]:size-4\x27|tailwind_classes,
        \x27data-action\x27: \x27click->select#selectItem pointermove->select#highlightItem pointerleave->select#unhighlightItem\x27,
    }) }}
>
    <span data-slot=\"select-item-indicator\" class=\"pointer-events-none absolute end-2 flex size-4 items-center justify-center opacity-0 group-aria-selected/select-item:opacity-100\">
        {{ component(\x27ux:icon\x27, { name: \x27lucide:check\x27, class: \x27size-4\x27 }) }}
    </span>
    <span data-slot=\"select-item-text\" class=\"flex flex-1 gap-2\">
        {##- The item label. -#}
        {%- block content %}{% endblock -%}
    </span>
</div>
", "components/Select/Item.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Select\\Item.html.twig");
    }
}
