<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* modules/contrib/field_gallery/templates/field-gallery.html.twig */
class __TwigTemplate_82fc6de6a53d80abbd4948c064d0bb8e extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 27
        yield "<div class=\"field-gallery-wrapper\">
    <div class=\"field-gallery-mainimage\">
        ";
        // line 29
        if (($context["mainimglink"] ?? null)) {
            // line 30
            yield "            <a href=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["url_next"] ?? null), "html", null, true);
            yield "\">
            ";
        }
        // line 32
        yield "            <img src=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["image"] ?? null), "html", null, true);
        yield "\" />
            ";
        // line 33
        if (($context["mainimglink"] ?? null)) {
            // line 34
            yield "            </a>
        ";
        }
        // line 36
        yield "    </div>

    ";
        // line 38
        if (($context["prev_next"] ?? null)) {
            // line 39
            yield "        <div class=\"field-gallery-actions\">
            <div class=\"field-gallery-prev ";
            // line 40
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["is_fst"] ?? null)) ? ("current") : ("")));
            yield "\">
                <a href=\"";
            // line 41
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["url_prev"] ?? null), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["text_prev"] ?? null), "html", null, true);
            yield "</a>
            </div>
            <div class=\"field-gallery-next ";
            // line 43
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["is_lst"] ?? null)) ? ("current") : ("")));
            yield "\">
                <a href=\"";
            // line 44
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["url_next"] ?? null), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["text_next"] ?? null), "html", null, true);
            yield "</a>
            </div>
        </div>
    ";
        }
        // line 48
        yield "    ";
        if (($context["thumbnails"] ?? null)) {
            // line 49
            yield "        <div class=\"field-gallery-thumbs\">
            ";
            // line 50
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["thumbnails"] ?? null));
            foreach ($context['_seq'] as $context["key"] => $context["item"]) {
                // line 51
                yield "                <a href=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "href", [], "any", false, false, true, 51), "html", null, true);
                yield "\" class=\"thumb-index-";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["key"], "html", null, true);
                yield " ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "class", [], "any", false, false, true, 51), "html", null, true);
                yield "\">
                    <img src=\"";
                // line 52
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "src", [], "any", false, false, true, 52), "html", null, true);
                yield "\" alt=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "alt", [], "any", false, false, true, 52), "html", null, true);
                yield "\" />
                </a>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['item'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 55
            yield "        </div>
    ";
        }
        // line 57
        yield "</div>

";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["mainimglink", "url_next", "image", "prev_next", "is_fst", "url_prev", "text_prev", "is_lst", "text_next", "thumbnails"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/contrib/field_gallery/templates/field-gallery.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  134 => 57,  130 => 55,  119 => 52,  110 => 51,  106 => 50,  103 => 49,  100 => 48,  91 => 44,  87 => 43,  80 => 41,  76 => 40,  73 => 39,  71 => 38,  67 => 36,  63 => 34,  61 => 33,  56 => 32,  50 => 30,  48 => 29,  44 => 27,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/contrib/field_gallery/templates/field-gallery.html.twig", "/app/web/modules/contrib/field_gallery/templates/field-gallery.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 29, "for" => 50];
        static $filters = ["escape" => 30];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['if', 'for'],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
