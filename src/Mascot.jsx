import { motion, useReducedMotion } from "motion/react";

const T = 5.5; // seconds per loop
const JUMP = [0, 0.6, 0.64, 0.72, 0.8, 0.85, 0.9, 1];
const ARMS = [0, 0.1, 0.18, 0.6, 0.7, 0.76, 0.82, 0.92];
const ANSWER = [0, 0.57, 0.6, 0.99, 1];
const limb = { className: "stroke-navy-900", strokeWidth: 9, strokeLinecap: "round", fill: "none" };

// The site's ₹ coin as a character. One loop: it bobs and blinks, wonders ("?" bubble, arm up, eyes on it),
// gets its answer (the bubble turns to a tick) and jumps with both arms up. Holds the wondering pose under reduced motion.
export function CoinMascot({ className }) {
  const still = useReducedMotion();
  const play = (animate, times, duration = T) => (still ? {} : { animate, transition: { duration, times, repeat: Infinity, ease: "easeInOut" } });
  return (
    <svg viewBox="0 0 240 250" className={`overflow-visible ${className}`} role="img" aria-label="A rupee coin character wonders about a question, gets the answer and jumps for joy">
      <motion.ellipse cx="120" cy="232" rx="58" ry="9" className="fill-navy-900/15" {...play({ scaleX: [1, 1, 1.08, 0.6, 1.08, 0.9, 1, 1] }, JUMP)} />
      {/* squash and stretch from the feet */}
      <motion.g style={{ originY: 1 }} {...play({ y: [0, 0, 6, -44, 0, -10, 0, 0], scaleY: [1, 1, 0.9, 1.06, 0.9, 1.03, 1, 1], scaleX: [1, 1, 1.07, 0.96, 1.07, 0.99, 1, 1] }, JUMP)}>
        <path d="M98 178 V214 M142 178 V214" {...limb} />
        <ellipse cx="92" cy="218" rx="15" ry="8" className="fill-navy-900" />
        <ellipse cx="148" cy="218" rx="15" ry="8" className="fill-navy-900" />
        {/* idle bob: the feet stay planted */}
        <motion.g {...play({ y: [0, -4, 0] }, undefined, 1.4)}>
          <motion.path d="M62 132 Q36 122 32 98" {...limb} style={{ originX: 1, originY: 1 }} initial={{ rotate: -75 }} {...play({ rotate: [-75, -75, -75, -75, 20, -10, 20, -75] }, ARMS)} />
          <motion.path d="M178 132 Q204 122 208 98" {...limb} style={{ originX: 0, originY: 1 }} initial={{ rotate: still ? 0 : 75 }} {...play({ rotate: [75, 75, 0, 0, -20, 10, -20, 75] }, ARMS)} />
          {/* the darker circle is the coin's edge, like the site's press-down buttons */}
          <circle cx="120" cy="128" r="72" className="fill-green-700" />
          <circle cx="120" cy="120" r="72" className="fill-green-400" />
          <circle cx="120" cy="120" r="59" fill="none" strokeWidth="5" className="stroke-green-300" />
          <path d="M68 90 Q80 66 104 56" fill="none" stroke="#fff" strokeOpacity="0.6" strokeWidth="6" strokeLinecap="round" />
          <motion.g {...play({ scaleY: [1, 1, 0.1, 1, 1] }, [0, 0.9, 0.94, 0.98, 1], 3.4)}>
            <ellipse cx="97" cy="108" rx="16" ry="19" fill="#fff" />
            <ellipse cx="143" cy="108" rx="16" ry="19" fill="#fff" />
            <motion.g initial={still ? { x: 5, y: -5 } : false} {...play({ x: [0, 0, 5, 5, 0, 0], y: [0, 0, -5, -5, 0, 0] }, [0, 0.1, 0.18, 0.58, 0.66, 1])}>
              <circle cx="99" cy="111" r="8" className="fill-navy-900" />
              <circle cx="145" cy="111" r="8" className="fill-navy-900" />
              <circle cx="102" cy="108" r="2.5" fill="#fff" />
              <circle cx="148" cy="108" r="2.5" fill="#fff" />
            </motion.g>
          </motion.g>
          <circle cx="76" cy="136" r="8" className="fill-green-600/45" />
          <circle cx="164" cy="136" r="8" className="fill-green-600/45" />
          <motion.path d="M107 140 Q120 152 133 140" {...limb} strokeWidth="5" {...play({ opacity: [1, 1, 0, 0, 1] }, [0, 0.62, 0.66, 0.9, 0.94])} />
          <motion.path d="M104 138 Q120 166 136 138 Z" className="fill-navy-900" initial={{ opacity: 0 }} {...play({ opacity: [0, 0, 1, 1, 0] }, [0, 0.62, 0.66, 0.9, 0.94])} />
          <text x="120" y="186" textAnchor="middle" className="font-display fill-green-700 text-[26px] font-extrabold">₹</text>
        </motion.g>
      </motion.g>
      {/* the bubble rides up with the jump so the coin doesn't leap into it */}
      <motion.g {...play({ y: [0, 0, 0, -44, 0, -10, 0, 0] }, JUMP)}>
      <motion.g style={{ originX: 0, originY: 1 }} initial={{ scale: still ? 1 : 0 }} {...play({ scale: [0, 0, 1.15, 1, 1, 1.25, 1, 1, 0] }, [0, 0.1, 0.16, 0.2, 0.56, 0.6, 0.64, 0.92, 1])}>
        <circle cx="166" cy="84" r="3.5" fill="#fff" />
        <circle cx="175" cy="71" r="5.5" fill="#fff" />
        <circle cx="202" cy="38" r="28" fill="#fff" strokeWidth="3" className="stroke-navy-100" />
        <motion.text x="202" y="51" textAnchor="middle" className="font-display fill-navy-900 text-[36px] font-extrabold" {...play({ opacity: [1, 1, 0, 0, 1] }, ANSWER)}>?</motion.text>
        <motion.path d="M189 39 l9 9 l17 -19" fill="none" strokeWidth="7" strokeLinecap="round" strokeLinejoin="round" className="stroke-green-500" initial={{ opacity: 0 }} {...play({ opacity: [0, 0, 1, 1, 0] }, ANSWER)} />
      </motion.g>
      </motion.g>
    </svg>
  );
}
