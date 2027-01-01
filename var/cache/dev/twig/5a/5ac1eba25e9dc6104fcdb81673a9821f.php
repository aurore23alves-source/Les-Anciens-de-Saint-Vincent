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

/* @UXToolkit/markdown/popover.html.twig */
class __TwigTemplate_272916beeddebee669eb09b721aa1836 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@UXToolkit/markdown/popover.html.twig"));

        // line 1
        yield "<span class=\"toolkit-popover\" data-controller=\"toolkit-popover\" data-toolkit-popover-id=\"";
        yield (string) $this->escaper->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 1, $this->source); })()), "html", null, true);
        yield "\"><button type=\"button\" class=\"toolkit-popover__trigger\" aria-describedby=\"";
        yield (string) $this->escaper->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 1, $this->source); })()), "html", null, true);
        yield "\" data-action=\"toolkit-popover#toggle\">?</button><span class=\"toolkit-popover__content\" id=\"";
        yield (string) $this->escaper->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 1, $this->source); })()), "html", null, true);
        yield "\" role=\"tooltip\" data-toolkit-popover-target=\"content\">";
        yield (string) (isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 1, $this->source); })());
        yield "</span></span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@UXToolkit/markdown/popover.html.twig";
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
        return array (  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<span class=\"toolkit-popover\" data-controller=\"toolkit-popover\" data-toolkit-popover-id=\"{{ id }}\"><button type=\"button\" class=\"toolkit-popover__trigger\" aria-describedby=\"{{ id }}\" data-action=\"toolkit-popover#toggle\">?</button><span class=\"toolkit-popover__content\" id=\"{{ id }}\" role=\"tooltip\" data-toolkit-popover-target=\"content\">{{ description|raw }}</span></span>
", "@UXToolkit/markdown/popover.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\ux-toolkit\\templates\\markdown\\popover.html.twig");
    }
}
