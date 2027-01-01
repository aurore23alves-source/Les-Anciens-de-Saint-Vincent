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

/* @UXToolkit/markdown/code_preview.html.twig */
class __TwigTemplate_2949f07f868dccd7951bcf37777177a5 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@UXToolkit/markdown/code_preview.html.twig"));

        // line 1
        if ((($tmp = (isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 1, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    <div class=\"toolkit-code-preview\">
        <iframe class=\"toolkit-code-preview__frame\" src=\"";
            // line 3
            yield (string) $this->escaper->escape((isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 3, $this->source); })()), "html", null, true);
            yield "\" loading=\"lazy\"></iframe>
    </div>
";
        } else {
            // line 6
            yield "    <div class=\"toolkit-code-preview toolkit-code-preview--static\" data-controller=\"toolkit-clipboard\">
        <button type=\"button\" class=\"toolkit-code-preview__copy\" data-toolkit-clipboard-target=\"button\" data-action=\"toolkit-clipboard#copy\">Copy</button>
        <pre><code data-toolkit-clipboard-target=\"source\">";
            // line 8
            yield (string) $this->escaper->escape((isset($context["code"]) || array_key_exists("code", $context) ? $context["code"] : (function () { throw new RuntimeError('Variable "code" does not exist.', 8, $this->source); })()), "html", null, true);
            yield "</code></pre>
    </div>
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
        return "@UXToolkit/markdown/code_preview.html.twig";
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
        return array (  65 => 8,  61 => 6,  55 => 3,  52 => 2,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if previewUrl %}
    <div class=\"toolkit-code-preview\">
        <iframe class=\"toolkit-code-preview__frame\" src=\"{{ previewUrl }}\" loading=\"lazy\"></iframe>
    </div>
{% else %}
    <div class=\"toolkit-code-preview toolkit-code-preview--static\" data-controller=\"toolkit-clipboard\">
        <button type=\"button\" class=\"toolkit-code-preview__copy\" data-toolkit-clipboard-target=\"button\" data-action=\"toolkit-clipboard#copy\">Copy</button>
        <pre><code data-toolkit-clipboard-target=\"source\">{{ code }}</code></pre>
    </div>
{% endif %}
", "@UXToolkit/markdown/code_preview.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\ux-toolkit\\templates\\markdown\\code_preview.html.twig");
    }
}
