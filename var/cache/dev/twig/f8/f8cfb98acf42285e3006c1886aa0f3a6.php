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

/* @UXToolkit/markdown/tabs.html.twig */
class __TwigTemplate_65416f7be4deaa52d656d92180910077 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@UXToolkit/markdown/tabs.html.twig"));

        // line 1
        yield "<div class=\"toolkit-tabs\" data-controller=\"toolkit-tabs\">
    <div class=\"toolkit-tabs__list\" role=\"tablist\">
        ";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tabs"]) || array_key_exists("tabs", $context) ? $context["tabs"] : (function () { throw new RuntimeError('Variable "tabs" does not exist.', 3, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tab"]) {
            // line 4
            yield "        <button type=\"button\" class=\"toolkit-tab\" role=\"tab\" aria-selected=\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 4) == (isset($context["active_tab_id"]) || array_key_exists("active_tab_id", $context) ? $context["active_tab_id"] : (function () { throw new RuntimeError('Variable "active_tab_id" does not exist.', 4, $this->source); })()))) ? ("true") : ("false"));
            yield "\" data-tab-id=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 4), "html", null, true);
            yield "\" data-toolkit-tabs-target=\"tab\" data-action=\"toolkit-tabs#select\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "title", [], "any", false, false, false, 4), "html", null, true);
            yield "</button>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tab'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 6
        yield "    </div>
    ";
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tabs"]) || array_key_exists("tabs", $context) ? $context["tabs"] : (function () { throw new RuntimeError('Variable "tabs" does not exist.', 7, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tab"]) {
            // line 8
            yield "    <div class=\"toolkit-tabs__panel\" role=\"tabpanel\" data-tab-id=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 8), "html", null, true);
            yield "\" data-toolkit-tabs-target=\"panel\"";
            yield (string) (((CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "id", [], "any", false, false, false, 8) == (isset($context["active_tab_id"]) || array_key_exists("active_tab_id", $context) ? $context["active_tab_id"] : (function () { throw new RuntimeError('Variable "active_tab_id" does not exist.', 8, $this->source); })()))) ? ("") : (" hidden"));
            yield ">
        ";
            // line 9
            yield (string) CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "content", [], "any", false, false, false, 9);
            yield "
    </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tab'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 12
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@UXToolkit/markdown/tabs.html.twig";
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
        return array (  96 => 12,  86 => 9,  79 => 8,  75 => 7,  72 => 6,  58 => 4,  54 => 3,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"toolkit-tabs\" data-controller=\"toolkit-tabs\">
    <div class=\"toolkit-tabs__list\" role=\"tablist\">
        {% for tab in tabs %}
        <button type=\"button\" class=\"toolkit-tab\" role=\"tab\" aria-selected=\"{{ tab.id == active_tab_id ? \x27true\x27 : \x27false\x27 }}\" data-tab-id=\"{{ tab.id }}\" data-toolkit-tabs-target=\"tab\" data-action=\"toolkit-tabs#select\">{{ tab.title }}</button>
        {% endfor %}
    </div>
    {% for tab in tabs %}
    <div class=\"toolkit-tabs__panel\" role=\"tabpanel\" data-tab-id=\"{{ tab.id }}\" data-toolkit-tabs-target=\"panel\"{{ tab.id == active_tab_id ? \x27\x27 : \x27 hidden\x27 }}>
        {{ tab.content|raw }}
    </div>
    {% endfor %}
</div>
", "@UXToolkit/markdown/tabs.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\ux-toolkit\\templates\\markdown\\tabs.html.twig");
    }
}
