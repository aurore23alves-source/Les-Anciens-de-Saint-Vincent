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

/* components/Select.html.twig */
class __TwigTemplate_79a7106a0c7541eeb4d9a655769a3701 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Select.html.twig"));

        // line 1
        $propsNames = ['id', 'name', 'value', 'disabled', 'required', 'open'];
        $context['attributes'] = $context['attributes']->without(...$propsNames);
        if (array_key_exists('id', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "id" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('id', $context)) {        
            throw new \Twig\Error\RuntimeError('Prop "id" should be defined.');            
        }        
        if (array_key_exists('name', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "name" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('name', $context)) {            $context['name'] = null;
        }        
        if (array_key_exists('name', $context['__context'] ?? [])) {
            $context['name'] = null;
        }
        if (array_key_exists('value', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "value" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('value', $context)) {            $context['value'] = "";
        }        
        if (array_key_exists('value', $context['__context'] ?? [])) {
            $context['value'] = "";
        }
        if (array_key_exists('disabled', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "disabled" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('disabled', $context)) {            $context['disabled'] = false;
        }        
        if (array_key_exists('disabled', $context['__context'] ?? [])) {
            $context['disabled'] = false;
        }
        if (array_key_exists('required', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "required" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('required', $context)) {            $context['required'] = false;
        }        
        if (array_key_exists('required', $context['__context'] ?? [])) {
            $context['required'] = false;
        }
        if (array_key_exists('open', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "open" in template "components/Select.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('open', $context)) {            $context['open'] = false;
        }        
        if (array_key_exists('open', $context['__context'] ?? [])) {
            $context['open'] = false;
        }
        foreach ($context['attributes']->all() as $key => $value) {
unset($context[$key]);
        }
        // line 15
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.id", (isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 15, $this->source); })()));
        // line 16
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.value", (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 16, $this->source); })()));
        // line 17
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.open", (isset($context["open"]) || array_key_exists("open", $context) ? $context["open"] : (function () { throw new RuntimeError('Variable "open" does not exist.', 17, $this->source); })()));
        // line 18
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.disabled", (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 18, $this->source); })()));
        // line 19
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.triggerId", (isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 19, $this->source); })()));
        // line 20
        $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->provide("select.contentId", (("select-" . (isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 20, $this->source); })())) . "-content"));
        // line 21
        yield "<div
    data-slot=\"select\"
    data-state=\"";
        // line 23
        yield (string) (((($tmp = (isset($context["open"]) || array_key_exists("open", $context) ? $context["open"] : (function () { throw new RuntimeError('Variable "open" does not exist.', 23, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("open") : ("closed"));
        yield "\"
    data-disabled=\"";
        // line 24
        yield (string) (((($tmp = (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 24, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
        yield "\"
    data-select-open-value=\"";
        // line 25
        yield (string) (((($tmp = (isset($context["open"]) || array_key_exists("open", $context) ? $context["open"] : (function () { throw new RuntimeError('Variable "open" does not exist.', 25, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
        yield "\"
    data-select-value-value=\"";
        // line 26
        yield (string) $this->escaper->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 26, $this->source); })()), "html", null, true);
        yield "\"
    ";
        // line 27
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 27, $this->source); })()), "defaults", [["class" => $this->env->getRuntime('TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime')->classes("group/select relative inline-block"), "data-controller" => "select"]], "method", false, false, false, 27), "html", null, true);
        // line 30
        yield "
>";
        // line 32
        if ( !(null === (isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 32, $this->source); })()))) {
            // line 33
            yield "<select
            name=\"";
            // line 34
            yield (string) $this->escaper->escape((isset($context["name"]) || array_key_exists("name", $context) ? $context["name"] : (function () { throw new RuntimeError('Variable "name" does not exist.', 34, $this->source); })()), "html", null, true);
            yield "\"
            tabindex=\"-1\"
            aria-hidden=\"true\"
            data-select-target=\"hiddenSelect\"
            class=\"sr-only\"
            ";
            // line 39
            if ((($tmp = (isset($context["required"]) || array_key_exists("required", $context) ? $context["required"] : (function () { throw new RuntimeError('Variable "required" does not exist.', 39, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "required";
            }
            // line 40
            yield "            ";
            if ((($tmp = (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 40, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "disabled";
            }
            // line 41
            yield "        ><option value=\"";
            yield (string) $this->escaper->escape((isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 41, $this->source); })()), "html", null, true);
            yield "\"></option></select>";
        }
        // line 44
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 45
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 44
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
        return "components/Select.html.twig";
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
        return array (  184 => 44,  175 => 45,  173 => 44,  168 => 41,  163 => 40,  159 => 39,  151 => 34,  148 => 33,  146 => 32,  143 => 30,  141 => 27,  137 => 26,  133 => 25,  129 => 24,  125 => 23,  121 => 21,  119 => 20,  117 => 19,  115 => 18,  113 => 17,  111 => 16,  109 => 15,  51 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## string Unique identifier set on the trigger, so a `<label for>` can point at it, and used to generate the internal Select IDs.
    id,
    ## string|null Name of the form field carrying the selected value.
    name = null,
    ## string The value selected on initial render.
    value = \x27\x27,
    ## boolean Whether the select is disabled.
    disabled = false,
    ## boolean Whether a value must be selected before the form can be submitted.
    required = false,
    ## boolean Whether the select is open on initial render.
    open = false
-%}
{%- do provide(\x27select.id\x27, id) -%}
{%- do provide(\x27select.value\x27, value) -%}
{%- do provide(\x27select.open\x27, open) -%}
{%- do provide(\x27select.disabled\x27, disabled) -%}
{%- do provide(\x27select.triggerId\x27, id) -%}
{%- do provide(\x27select.contentId\x27, \x27select-\x27 ~ id ~ \x27-content\x27) -%}
<div
    data-slot=\"select\"
    data-state=\"{{ open ? \x27open\x27 : \x27closed\x27 }}\"
    data-disabled=\"{{ disabled ? \x27true\x27 : \x27false\x27 }}\"
    data-select-open-value=\"{{ open ? \x27true\x27 : \x27false\x27 }}\"
    data-select-value-value=\"{{ value }}\"
    {{ attributes.defaults({
        class: \x27group/select relative inline-block\x27|tailwind_classes,
        \x27data-controller\x27: \x27select\x27,
    }) }}
>
    {%- if name is not null -%}
        <select
            name=\"{{ name }}\"
            tabindex=\"-1\"
            aria-hidden=\"true\"
            data-select-target=\"hiddenSelect\"
            class=\"sr-only\"
            {% if required %}required{% endif %}
            {% if disabled %}disabled{% endif %}
        ><option value=\"{{ value }}\"></option></select>
    {%- endif -%}
    {##- A `Select:Trigger` and a `Select:Content`. -#}
    {%- block content %}{% endblock -%}
</div>
", "components/Select.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Select.html.twig");
    }
}
