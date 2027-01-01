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

/* components/Pagination/Previous.html.twig */
class __TwigTemplate_72052579ef4b643987536cf421f02d14 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Pagination/Previous.html.twig"));

        // line 1
        $propsNames = ['text'];
        $context['attributes'] = $context['attributes']->without(...$propsNames);
        if (array_key_exists('text', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "text" in template "components/Pagination/Previous.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('text', $context)) {            $context['text'] = "Previous";
        }        
        if (array_key_exists('text', $context['__context'] ?? [])) {
            $context['text'] = "Previous";
        }
        foreach ($context['attributes']->all() as $key => $value) {
unset($context[$key]);
        }
        // line 5
        $_v0 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v1 = 'Pagination:Link';
        $_v2 = ["aria-label" => "Go to previous page", "size" => "default",  ...CoreExtension::getAttribute($this->env, $this->source, (isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 5, $this->source); })()), "defaults", [["class" => $this->env->getRuntime('TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime')->classes("ps-1.5!")]], "method", false, false, false, 5)];
        $preRendered = $_v0->preRender($_v1, $_v2);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v0->startEmbedComponent($_v1, $_v2, $context, "components/Pagination/Previous.html.twig", 27589646281);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->passThrough($blocks, $passedThroughBlocks);
            $this->load("components/Pagination/Previous.html.twig", 5, "27589646281")->display($embeddedContext, $embeddedBlocks);
            $_v0->finishEmbedComponent();
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/Pagination/Previous.html.twig";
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
        return array (  62 => 5,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## string The label text.
    text = \x27Previous\x27
-%}
{% component \x27Pagination:Link\x27 with { \x27aria-label\x27: \x27Go to previous page\x27, size: \x27default\x27, ...attributes.defaults({class: \x27ps-1.5!\x27|tailwind_classes}) } %}
    {% block content %}{{ component(\x27ux:icon\x27, { name: \x27lucide:chevron-left\x27, \x27data-icon\x27: \x27inline-start\x27, class: \x27rtl:rotate-180\x27 }) }}
    <span class=\"hidden sm:block\">{{ text }}</span>
{% endblock %}{% endcomponent %}
", "components/Pagination/Previous.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Pagination\\Previous.html.twig");
    }
}


/* components/Pagination/Previous.html.twig */
class __TwigTemplate_72052579ef4b643987536cf421f02d14___27589646281 extends Template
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

        $this->blocks = [
            'outer__block_fallback' => [$this, 'block_outer__block_fallback'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        $macros = $this->macros;
        return $this->load((isset($context["__parent__"]) || array_key_exists("__parent__", $context) ? $context["__parent__"] : (function () { throw new RuntimeError('Variable "__parent__" does not exist.', 5, $this->source); })()), 5);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Pagination/Previous.html.twig"));

        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_outer__block_fallback(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "outer__block_fallback"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield (string) $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->render("ux:icon", ["name" => "lucide:chevron-left", "data-icon" => "inline-start", "class" => "rtl:rotate-180"]);
        yield "
    <span class=\"hidden sm:block\">";
        // line 7
        yield (string) $this->escaper->escape((isset($context["text"]) || array_key_exists("text", $context) ? $context["text"] : (function () { throw new RuntimeError('Variable "text" does not exist.', 7, $this->source); })()), "html", null, true);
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
        return "components/Pagination/Previous.html.twig";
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
        return array (  199 => 7,  186 => 6,  62 => 5,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## string The label text.
    text = \x27Previous\x27
-%}
{% component \x27Pagination:Link\x27 with { \x27aria-label\x27: \x27Go to previous page\x27, size: \x27default\x27, ...attributes.defaults({class: \x27ps-1.5!\x27|tailwind_classes}) } %}
    {% block content %}{{ component(\x27ux:icon\x27, { name: \x27lucide:chevron-left\x27, \x27data-icon\x27: \x27inline-start\x27, class: \x27rtl:rotate-180\x27 }) }}
    <span class=\"hidden sm:block\">{{ text }}</span>
{% endblock %}{% endcomponent %}
", "components/Pagination/Previous.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Pagination\\Previous.html.twig");
    }
}
