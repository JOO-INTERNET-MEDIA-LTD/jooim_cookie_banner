<?php
/** Pure appearance tokens. No tracking, filesystem writes or visitor consent access. */
class JooimConsentAppearance
{
    public static function colors()
    {
        $groups = [
            'Banner' => ['bg'=>'Background','text'=>'Main text','secondary'=>'Secondary text','heading'=>'Heading','border'=>'Border'],
            'Dialog' => ['bg'=>'Background','text'=>'Main text','secondary'=>'Secondary text','heading'=>'Heading','border'=>'Border','overlay'=>'Overlay','category'=>'Category headings'],
            'Links and controls' => ['link'=>'Links','link_hover'=>'Link hover','link_focus'=>'Link focus','control_active'=>'Active control','control_inactive'=>'Inactive control','control_border'=>'Control border','control_focus'=>'Control focus','control_disabled'=>'Disabled control'],
        ];
        $result = [];
        foreach ($groups as $group=>$items) foreach ($items as $key=>$label) {
            $name = $group === 'Banner' ? 'banner_'.$key : ($group === 'Dialog' ? 'dialog_'.$key : $key);
            $result[$name] = ['group'=>$group,'label'=>$label];
        }
        foreach (['accept'=>'Accept all','reject'=>'Reject optional','save'=>'Save choices','open'=>'Cookie settings','close'=>'Close without saving'] as $kind=>$label) {
            foreach (['bg'=>'Background','text'=>'Main text','border'=>'Border','hover_bg'=>'Hover background','hover_text'=>'Hover text','hover_border'=>'Hover border','focus'=>'Keyboard focus'] as $state=>$text) {
                $result[$kind.'_'.$state] = ['group'=>$label,'label'=>$text];
            }
        }
        return $result;
    }

    public static function defaults($preset = 'light')
    {
        $dark = $preset === 'dark';
        $result = ['preset'=>$dark?'dark':'light','radius'=>10,'button_radius'=>6,'border_width'=>1,'overlay_opacity'=>50,
            'position'=>'bottom','layout'=>'bar','spacing'=>'standard','buttons'=>'wrap','mobile_buttons'=>'stack'];
        foreach (self::colors() as $key=>$spec) {
            $value = $dark ? '#F4F7FA' : '#172B3A';
            if (substr($key,-3)==='_bg' || substr($key,-9)==='_inactive') $value = $dark?'#172B3A':'#FFFFFF';
            if (strpos($key,'border')!==false) $value = $dark?'#A8BFCE':'#637785';
            if (strpos($key,'secondary')!==false) $value = $dark?'#D2DFE8':'#536B7D';
            if (strpos($key,'hover_bg')!==false) $value = $dark?'#304B60':'#E7F0F5';
            if ($key==='link'||$key==='link_hover'||$key==='control_active') $value = $dark?'#95D8FF':'#005493';
            if (strpos($key,'focus')!==false) $value = $dark?'#FFD166':'#005FCC';
            if ($key==='control_disabled') $value = $dark?'#A8BFCE':'#637785';
            if ($key==='dialog_overlay') $value = '#000000';
            $result[$key] = $value;
        }
        return $result;
    }

    public static function validate($input)
    {
        if (!is_array($input) || array_diff(array_keys($input),array_keys(self::defaults()))) return null;
        $result = self::defaults();
        foreach (self::colors() as $key=>$unused) {
            $value = $input[$key] ?? $result[$key];
            if (!is_string($value) || !preg_match('/^#[a-fA-F0-9]{6}$/D',$value)) return null;
            $result[$key] = strtoupper($value);
        }
        foreach (['radius'=>32,'button_radius'=>24,'border_width'=>4,'overlay_opacity'=>90] as $key=>$max) {
            $value = $input[$key] ?? $result[$key];
            if (!is_scalar($value) || !ctype_digit((string)$value) || (int)$value>$max) return null;
            $result[$key]=(int)$value;
        }
        foreach (['preset'=>['light','dark','custom'],'position'=>['top','bottom'],'layout'=>['bar','card'],'spacing'=>['compact','standard'],'buttons'=>['wrap','stack'],'mobile_buttons'=>['wrap','stack']] as $key=>$values) {
            $value=$input[$key]??$result[$key];if(!is_string($value)||!in_array($value,$values,true))return null;$result[$key]=$value;
        }
        return $result;
    }

    public static function style($settings)
    {
        $settings=self::validate($settings)??self::defaults();$css='';
        foreach(self::colors() as $key=>$unused)$css.='--joo-'.str_replace('_','-',$key).':'.$settings[$key].';';
        foreach(['radius','button_radius','border_width'] as $key)$css.='--joo-'.str_replace('_','-',$key).':'.$settings[$key].'px;';
        $hex=$settings['dialog_overlay'];$css.='--joo-overlay:rgba('.hexdec(substr($hex,1,2)).','.hexdec(substr($hex,3,2)).','.hexdec(substr($hex,5,2)).','.($settings['overlay_opacity']/100).');';
        return $css;
    }

    private static function e($value){return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
    public static function render($ui,$settings,$token,$preview)
    {
        $html='<div id="joo-panel-appearance" role="tabpanel" aria-labelledby="joo-tab-appearance"><form method="post" class="jb-form" data-joo-appearance>'.$token;
        $html.='<p>'.$ui->t('Customize the cookie banner and preferences dialog. Appearance never changes consent.').'</p>';
        $html.='<div class="jb-grid">'.$ui->field('joo_appearance[preset]','Color preset',$settings['preset'],'select',['light'=>'Light','dark'=>'Dark','custom'=>'Custom']);
        foreach(['position'=>['Banner position',['bottom'=>'Bottom','top'=>'Top']], 'layout'=>['Banner layout',['bar'=>'Full width','card'=>'Card']], 'spacing'=>['Spacing',['standard'=>'Standard','compact'=>'Compact']], 'buttons'=>['Button arrangement',['wrap'=>'Wrap','stack'=>'Stack']], 'mobile_buttons'=>['Mobile buttons',['stack'=>'Stack','wrap'=>'Wrap']]] as $key=>$spec)$html.=$ui->field('joo_appearance['.$key.']',$spec[0],$settings[$key],'select',$spec[1]);
        foreach(['radius'=>['Border radius',32],'button_radius'=>['Button radius',24],'border_width'=>['Border width',4],'overlay_opacity'=>['Overlay opacity',90]] as $key=>$spec)$html.=str_replace('<input type="number"','<input min="0" max="'.$spec[1].'" type="number"',$ui->field('joo_appearance['.$key.']',$spec[0],$settings[$key],'number',[],'Values are in pixels, except overlay opacity in percent.'));
        $html.='</div>';$group='';
        foreach(self::colors() as $key=>$spec){
            if($group!==$spec['group']){if($group!=='')$html.='</div></fieldset>';$group=$spec['group'];$html.='<fieldset class="jb-color-group"><legend>'.$ui->t($group).'</legend><div class="jb-color-grid">';}
            $id='joo-color-'.$key;$label=$spec['label'];$name='joo_appearance['.$key.']';
            $html.='<div class="jb-color-field"><label for="'.$id.'">'.$ui->t($label).'</label><div class="jb-color-input"><input type="color" value="'.self::e($settings[$key]).'" data-joo-color="'.$key.'" aria-label="'.$ui->t($group).' — '.$ui->t($label).'"><input type="text" id="'.$id.'" name="'.$name.'" value="'.self::e($settings[$key]).'" pattern="#[a-fA-F0-9]{6}" maxlength="7" required data-joo-hex="'.$key.'"><button type="button" class="jb-color-reset" data-joo-reset="'.$key.'" aria-label="'.$ui->t('Reset color').' — '.$ui->t($group).' — '.$ui->t($label).'">'.$ui->t('Reset color').'</button></div></div>';
        }
        $html.='</div></fieldset><div class="jb-preview-toolbar"><label>'.$ui->t('Preview size').' <select data-joo-preview-size><option value="desktop">'.$ui->t('Desktop').'</option><option value="mobile">'.$ui->t('Mobile').'</option></select></label><label>'.$ui->t('Preview component').' <select data-joo-preview-surface><option value="banner">'.$ui->t('Banner').'</option><option value="dialog">'.$ui->t('Dialog').'</option></select></label><label>'.$ui->t('Preview state').' <select data-joo-preview-state><option value="normal">'.$ui->t('Normal').'</option><option value="hover">'.$ui->t('Hover').'</option><option value="focus">'.$ui->t('Keyboard focus').'</option></select></label></div>';
        $html.='<div class="alert alert-warning" data-joo-contrast role="status" aria-live="polite" hidden></div><div class="jb-preview-stage"><iframe title="'.$ui->t('Isolated cookie banner preview').'" sandbox="allow-scripts" data-joo-preview srcdoc="'.self::e($preview).'"></iframe></div>';
        $html.=$ui->save('joo_save_appearance').'<div class="jb-actions"><button type="submit" class="btn btn-default" name="joo_reset_appearance" value="1" data-joo-confirm="'.$ui->t('Restore default appearance?').'">'.$ui->t('Restore default appearance').'</button></div></form></div>';
        return $html;
    }
}
