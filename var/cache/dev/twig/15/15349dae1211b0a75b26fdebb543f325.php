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

/* components/Pagination/Link.html.twig */
class __TwigTemplate_64a37d0a99dfe088cc4883bccdbed33b extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Pagination/Link.html.twig"));

        // line 1
        $propsNames = ['active'];
        $context['attributes'] = $context['attributes']->without(...$propsNames);
        if (array_key_exists('active', $context['__props'] ?? [])) {
            $componentClass = isset($context['this']) ? get_debug_type($context['this']) : "";
            throw new \Twig\Error\RuntimeError('Cannot define prop "active" in template "components/Pagination/Link.html.twig". Property already defined in component class "'.$componentClass.'".');
        }
        if (!array_key_exists('active', $context)) {            $context['active'] = false;
        }        
        if (array_key_exists('active', $context['__context'] ?? [])) {
            $context['active'] = false;
        }
        foreach ($context['attributes']->all() as $key => $value) {
unset($context[$key]);
        }
        // line 5
        $_v0 = $this->env->getRuntime("Symfony\\UX\\TwigComponent\\Twig\\ComponentRuntime");
        $_v1 = 'Button';
        $_v2 = ["as" => "a", "variant" => (((($tmp = (isset($context["active"]) || array_key_exists("active", $context) ? $context["active"] : (function () { throw new RuntimeError('Variable "active" does not exist.', 5, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("outline") : ("ghost")), "size" => "icon", "aria-current" => (((($tmp = (isset($context["active"]) || array_key_exists("active", $context) ? $context["active"] : (function () { throw new RuntimeError('Variable "active" does not exist.', 5, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("page") : ("false")), "data-slot" => "pagination-link", "data-active" => (((($tmp = (isset($context["active"]) || array_key_exists("active", $context) ? $context["active"] : (function () { throw new RuntimeError('Variable "active" does not exist.', 5, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false")),  ...(isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 5, $this->source); })())];
        $preRendered = $_v0->preRender($_v1, $_v2);
        if (null !== $preRendered) {
            yield $preRendered; 
        } else {
            $preRenderEvent = $_v0->startEmbedComponent($_v1, $_v2, $context, "components/Pagination/Link.html.twig", 4046504621);
            $embeddedContext = $preRenderEvent->getVariables();
            $embeddedBlocks = $embeddedContext["outerBlocks"]->convert($blocks, 4046504621, $this, $hostEmbeddedTemplateIndex);
            $this->load("components/Pagination/Link.html.twig", 5, "4046504621")->display($embeddedContext, $embeddedBlocks);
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
        return "components/Pagination/Link.html.twig";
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
    ## boolean Whether this is the current page.
    active = false
-%}
{% component \x27Button\x27 with { as: \x27a\x27, variant: (active ? \x27outline\x27 : \x27ghost\x27), size: \x27icon\x27, \x27aria-current\x27: (active ? \x27page\x27 : \x27false\x27), \x27data-slot\x27: \x27pagination-link\x27, \x27data-active\x27: (active ? \x27true\x27 : \x27false\x27), ...attributes } %}
    {##- The page number or navigation icon. -#}
    {% block content %}{{- block(outerBlocks.content) -}}
{% endblock %}{% endcomponent %}
", "components/Pagination/Link.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Pagination\\Link.html.twig");
    }
}


/* components/Pagination/Link.html.twig */
class __TwigTemplate_64a37d0a99dfe088cc4883bccdbed33b___4046504621 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Pagination/Link.html.twig"));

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

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        yield from         $this->unwrap()->yieldBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["outerBlocks"]) || array_key_exists("outerBlocks", $context) ? $context["outerBlocks"] : (function () { throw new RuntimeError('Variable "outerBlocks" does not exist.', 7, $this->source); })()), "content", [], "any", false, false, false, 7), $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/Pagination/Link.html.twig";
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
        return array (  183 => 7,  62 => 5,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- props
    ## boolean Whether this is the current page.
    active = false
-%}
{% component \x27Button\x27 with { as: \x27a\x27, variant: (active ? \x27outline\x27 : \x27ghost\x27), size: \x27icon\x27, \x27aria-current\x27: (active ? \x27page\x27 : \x27false\x27), \x27data-slot\x27: \x27pagination-link\x27, \x27data-active\x27: (active ? \x27true\x27 : \x27false\x27), ...attributes } %}
    {##- The page number or navigation icon. -#}
    {% block content %}{{- block(outerBlocks.content) -}}
{% endblock %}{% endcomponent %}
", "components/Pagination/Link.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Pagination\\Link.html.twig");
    }
}
