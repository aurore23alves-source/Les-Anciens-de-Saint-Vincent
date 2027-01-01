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

/* components/Select/Label.html.twig */
class __TwigTemplate_3c75b6e9ab6648143952619bc11138bb extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/Select/Label.html.twig"));

        // line 1
        $context["_selectGroup_labelId"] = $this->env->getRuntime('Symfony\UX\TwigComponent\Twig\ComponentRuntime')->inject("selectGroup.labelId", null);
        // line 2
        yield "<div
    ";
        // line 3
        if ( !(null === (isset($context["_selectGroup_labelId"]) || array_key_exists("_selectGroup_labelId", $context) ? $context["_selectGroup_labelId"] : (function () { throw new RuntimeError('Variable "_selectGroup_labelId" does not exist.', 3, $this->source); })()))) {
            yield "id=\"";
            yield (string) $this->escaper->escape((isset($context["_selectGroup_labelId"]) || array_key_exists("_selectGroup_labelId", $context) ? $context["_selectGroup_labelId"] : (function () { throw new RuntimeError('Variable "_selectGroup_labelId" does not exist.', 3, $this->source); })()), "html", null, true);
            yield "\"";
        }
        // line 4
        yield "    data-slot=\"select-label\"
    ";
        // line 5
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["attributes"]) || array_key_exists("attributes", $context) ? $context["attributes"] : (function () { throw new RuntimeError('Variable "attributes" does not exist.', 5, $this->source); })()), "defaults", [["class" => $this->env->getRuntime('TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime')->classes("px-1.5 py-1 text-xs text-muted-foreground")]], "method", false, false, false, 5), "html", null, true);
        // line 7
        yield "
>";
        // line 10
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 11
        yield "</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 10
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
        return "components/Select/Label.html.twig";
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
        return array (  81 => 10,  72 => 11,  70 => 10,  67 => 7,  65 => 5,  62 => 4,  56 => 3,  53 => 2,  51 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{%- set _selectGroup_labelId = inject(\x27selectGroup.labelId\x27, null) -%}
<div
    {% if _selectGroup_labelId is not null %}id=\"{{ _selectGroup_labelId }}\"{% endif %}
    data-slot=\"select-label\"
    {{ attributes.defaults({
        class: \x27px-1.5 py-1 text-xs text-muted-foreground\x27|tailwind_classes,
    }) }}
>
    {##- The label text. -#}
    {%- block content %}{% endblock -%}
</div>
", "components/Select/Label.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\components\\Select\\Label.html.twig");
    }
}
