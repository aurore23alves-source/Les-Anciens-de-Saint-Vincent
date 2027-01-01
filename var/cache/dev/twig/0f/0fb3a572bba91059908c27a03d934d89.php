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

/* components/Select/Value.html.twig */
class __TwigTemplate_e159f7bad399958419601164e6a44692 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Select/Value.html.twig"));

        // line 1
        $propsNames = ['placeholder'];
        $context['attributes'] = $context['attributes']->without(...$propsNames);
        if (array_key_exists('placeholder', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "placeholder" in template "components/Select/Value.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('placeholder', $context)) {            $context['placeholder'] = "";
        }        
        if (array_key_exists('placeholder', $context['__context'] ?? [])) {
            $context['placeholder'] = "";
        }
        foreach ($context['attributes']->all() as $key => $value) {
unset($context[$key]);
        }
        // line 5
        yield "<span
    data-slot=\"select-value\"
    data-select-target=\"value\"
    data-placeholder=\"";
        // line 8
        yield (string) $this->escaper->escape((isset($context["placeholder"]) || array_key_exists("placeholder", $context) ? $context["placeholder"] : (function () { throw new RuntimeError('Variable "placeholder" does not exist.', 8, $this->source); })()), "html", null, true);
        yield "\"
    ";
        // line 9
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 9, $this->source); })()), "defaults", [["class" => $this->env->getRuntime('TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime')->classes("flex flex-1 text-start")]], "method", false, false, false, 9), "html", null, true);
        // line 11
        yield "
>";
        // line 12
        yield (string) $this->escaper->escape((isset($context["placeholder"]) || array_key_exists("placeholder", $context) ? $context["placeholder"] : (function () { throw new RuntimeError('Variable "placeholder" does not exist.', 12, $this->source); })()), "html", null, true);
        yield "</span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/Select/Value.html.twig";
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
        return array (  79 => 12,  76 => 11,  74 => 9,  70 => 8,  65 => 5,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## string Text shown while no option is selected.
    placeholder = \x27\x27
-%}
<span
    data-slot=\"select-value\"
    data-select-target=\"value\"
    data-placeholder=\"{{ placeholder }}\"
    {{ attributes.defaults({
        class: \x27flex flex-1 text-start\x27|tailwind_classes,
    }) }}
>{{ placeholder }}</span>
", "components/Select/Value.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Select\\Value.html.twig");
    }
}
